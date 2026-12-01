<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostRequest;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $search = $request->input('search');

        $posts = Post::when($search, fn ($q, $s) => $q->where('title', 'like', "%{$s}%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->wantsJson()) {
            return response()->json($posts);
        }

        return view('posts.index', compact('posts', 'search'));
    }

    public function show(Post $post): JsonResponse
    {
        return response()->json($post);
    }

    public function create(): View
    {
        return view('posts.create');
    }

    public function store(PostRequest $request): RedirectResponse|JsonResponse
    {
        $path = $request->hasFile('image')
            ? $this->storeImage($request->file('image'))
            : null;

        $post = Post::create([
            'title'       => $request->title,
            'description' => $request->description,
            'image'       => $path,
        ]);

        if ($request->routeIs('api.posts.store')) {
            return response()->json($post, 201);
        }

        return redirect()->route('posts.index')->with('success', 'Post created successfully.');
    }

    public function edit(Post $post): View
    {
        return view('posts.edit', compact('post'));
    }

    public function update(PostRequest $request, Post $post): RedirectResponse|JsonResponse
    {
        $oldPath = $post->image;
        $newPath = null;

        // Replacement takes priority over removal.
        // If a new image is uploaded, it replaces the existing one regardless of remove_image.
        if ($request->hasFile('image')) {
            $newPath = $this->storeImage($request->file('image'));
        }

        // Determine the final image value:
        //   - New upload  → use new path
        //   - Remove flag → set null
        //   - Otherwise   → keep existing path
        $imagePath = match (true) {
            $newPath !== null          => $newPath,
            (bool) $request->boolean('remove_image') => null,
            default                    => $oldPath,
        };

        try {
            $post->update([
                'title'       => $request->title,
                'description' => $request->description,
                'image'       => $imagePath,
            ]);
        } catch (\Throwable $e) {
            // DB update failed — clean up any newly uploaded file so it does not become orphaned.
            if ($newPath) {
                $this->deleteImage($newPath);
            }
            throw $e;
        }

        // DB update succeeded. Now clean up old storage where appropriate.
        // We only delete the old file when the DB no longer references it.
        if ($newPath !== null && $oldPath !== null) {
            // Replaced: new file stored, DB updated — safe to remove old file.
            $this->deleteImage($oldPath);
        } elseif ($newPath === null && $imagePath === null && $oldPath !== null) {
            // Removed: no replacement uploaded, remove_image was set — safe to remove old file.
            $this->deleteImage($oldPath);
        }

        if ($request->routeIs('api.posts.update')) {
            return response()->json($post);
        }

        return redirect()->route('posts.index')->with('success', 'Post updated successfully.');
    }

    public function destroy(Request $request, Post $post): RedirectResponse|Response
    {
        $imagePath = $post->image;

        $post->delete();

        $this->deleteImage($imagePath);

        if ($request->routeIs('api.posts.destroy')) {
            return response()->noContent();
        }

        return redirect()->route('posts.index')->with('success', 'Post deleted successfully.');
    }

    private function storeImage(UploadedFile $file): string
    {
        return $file->store('images', 'public');
    }

    private function deleteImage(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }
}
