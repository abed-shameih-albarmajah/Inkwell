<?php

namespace Tests\Feature;

use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PostTest extends TestCase
{
    use RefreshDatabase;

    // =========================================================================
    // Index
    // =========================================================================

    public function test_index_returns_ok(): void
    {
        $this->get(route('posts.index'))->assertOk();
    }

    public function test_index_displays_posts(): void
    {
        Post::factory()->create(['title' => 'Hello World']);

        $this->get(route('posts.index'))
            ->assertOk()
            ->assertSeeText('Hello World');
    }

    public function test_search_filters_by_title(): void
    {
        Post::factory()->create(['title' => 'Laravel Testing Guide']);
        Post::factory()->create(['title' => 'Vue.js for Beginners']);

        $this->get(route('posts.index', ['search' => 'Laravel']))
            ->assertSeeText('Laravel Testing Guide')
            ->assertDontSeeText('Vue.js for Beginners');
    }

    public function test_search_shows_empty_state_when_no_match(): void
    {
        Post::factory()->create(['title' => 'PHP Basics']);

        $this->get(route('posts.index', ['search' => 'nonexistent-xyz']))
            ->assertOk()
            ->assertSeeText('Not found');
    }

    public function test_pagination_shows_ten_per_page(): void
    {
        Post::factory()->count(11)->create();

        $response = $this->get(route('posts.index'));
        $response->assertOk();

        $posts = $response->viewData('posts');
        $this->assertCount(10, $posts->items());
        $this->assertEquals(11, $posts->total());
    }

    public function test_pagination_page_two_shows_remaining_post(): void
    {
        Post::factory()->count(11)->create();

        $posts = $this->get(route('posts.index', ['page' => 2]))
            ->assertOk()
            ->viewData('posts');

        $this->assertCount(1, $posts->items());
    }

    public function test_search_query_is_preserved_in_pagination_links(): void
    {
        // Create 11 posts with distinct but searchable titles.
        foreach (range(1, 11) as $i) {
            Post::factory()->create(['title' => "Searchable Post {$i}"]);
        }

        $this->get(route('posts.index', ['search' => 'Searchable']))
            ->assertOk()
            ->assertSee('search=Searchable');
    }

    // =========================================================================
    // Create page
    // =========================================================================

    public function test_create_page_returns_ok(): void
    {
        $this->get(route('posts.create'))->assertOk();
    }

    // =========================================================================
    // Store — title uniqueness (matrix A)
    // =========================================================================

    public function test_store_succeeds_with_unique_title(): void
    {
        $this->post(route('posts.store'), [
            'title'       => 'A Brand New Title',
            'description' => 'Some content.',
        ])
            ->assertRedirect(route('posts.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('posts', ['title' => 'A Brand New Title']);
    }

    public function test_store_rejects_duplicate_title(): void
    {
        Post::factory()->create(['title' => 'Taken Title']);

        $this->post(route('posts.store'), [
            'title'       => 'Taken Title',
            'description' => 'Different content.',
        ])->assertSessionHasErrors('title');

        $this->assertDatabaseCount('posts', 1);
    }

    public function test_store_rejects_duplicate_title_case_insensitive(): void
    {
        Post::factory()->create(['title' => 'Case Test']);

        $this->post(route('posts.store'), [
            'title'       => 'case test',
            'description' => 'Lower case variant.',
        ])->assertSessionHasErrors('title');

        $this->assertDatabaseCount('posts', 1);
    }

    public function test_store_rejects_missing_title(): void
    {
        $this->post(route('posts.store'), [
            'description' => 'No title submitted.',
        ])->assertSessionHasErrors('title');

        $this->assertDatabaseCount('posts', 0);
    }

    public function test_store_rejects_empty_title(): void
    {
        $this->post(route('posts.store'), [
            'title'       => '',
            'description' => 'Empty title.',
        ])->assertSessionHasErrors('title');

        $this->assertDatabaseCount('posts', 0);
    }

    public function test_store_rejects_title_exceeding_255_characters(): void
    {
        $this->post(route('posts.store'), [
            'title'       => str_repeat('a', 256),
            'description' => 'Too long.',
        ])->assertSessionHasErrors('title');

        $this->assertDatabaseCount('posts', 0);
    }

    public function test_store_trims_whitespace_from_title(): void
    {
        $this->post(route('posts.store'), [
            'title'       => '  Padded Title  ',
            'description' => 'Has surrounding spaces.',
        ])->assertRedirect(route('posts.index'));

        $this->assertDatabaseHas('posts', ['title' => 'Padded Title']);
        $this->assertDatabaseMissing('posts', ['title' => '  Padded Title  ']);
    }

    public function test_store_rejects_whitespace_padded_title_that_matches_existing(): void
    {
        Post::factory()->create(['title' => 'Trimmed Title']);

        $this->post(route('posts.store'), [
            'title'       => '  Trimmed Title  ',
            'description' => 'Should conflict after trim.',
        ])->assertSessionHasErrors('title');

        $this->assertDatabaseCount('posts', 1);
    }

    // =========================================================================
    // Store — image formats (IB-3, IB-4, IB-5)
    // =========================================================================

    public function test_store_creates_post_without_image(): void
    {
        $this->post(route('posts.store'), [
            'title'       => 'My First Post',
            'description' => 'A great description.',
        ])
            ->assertRedirect(route('posts.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('posts', [
            'title' => 'My First Post',
            'image' => null,
        ]);
    }

    public function test_store_creates_post_with_image(): void
    {
        Storage::fake('public');

        $this->post(route('posts.store'), [
            'title'       => 'Post With Image',
            'description' => 'Has a photo.',
            'image'       => UploadedFile::fake()->create('photo.jpg', 100, 'image/jpeg'),
        ])->assertRedirect(route('posts.index'));

        $post = Post::where('title', 'Post With Image')->firstOrFail();
        $this->assertNotNull($post->image);
        Storage::disk('public')->assertExists($post->image);
    }

    public function test_store_fails_validation_when_title_and_description_are_empty(): void
    {
        $this->post(route('posts.store'), ['title' => '', 'description' => ''])
            ->assertSessionHasErrors(['title', 'description']);

        $this->assertDatabaseCount('posts', 0);
    }

    public function test_store_rejects_pdf_upload(): void
    {
        Storage::fake('public');

        $this->post(route('posts.store'), [
            'title'       => 'PDF Post',
            'description' => 'Trying a PDF.',
            'image'       => UploadedFile::fake()->create('file.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors('image');

        $this->assertDatabaseCount('posts', 0);
        Storage::disk('public')->assertDirectoryEmpty('images');
    }

    public function test_store_rejects_txt_upload(): void
    {
        Storage::fake('public');

        $this->post(route('posts.store'), [
            'title'       => 'TXT Post',
            'description' => 'Trying a TXT.',
            'image'       => UploadedFile::fake()->create('file.txt', 100, 'text/plain'),
        ])->assertSessionHasErrors('image');

        $this->assertDatabaseCount('posts', 0);
        Storage::disk('public')->assertDirectoryEmpty('images');
    }

    public static function acceptedImageFormats(): array
    {
        return [
            'png'  => ['photo.png',  'image/png'],
            'jpg'  => ['photo.jpg',  'image/jpeg'],
            'jpeg' => ['photo.jpeg', 'image/jpeg'],
            'webp' => ['photo.webp', 'image/webp'],
        ];
    }

    #[DataProvider('acceptedImageFormats')]
    public function test_store_accepts_valid_image_format(string $filename, string $mimeType): void
    {
        Storage::fake('public');

        $this->post(route('posts.store'), [
            'title'       => 'Image Post',
            'description' => 'Valid image.',
            'image'       => UploadedFile::fake()->create($filename, 100, $mimeType),
        ])->assertRedirect(route('posts.index'))->assertSessionHasNoErrors();

        $post = Post::where('title', 'Image Post')->firstOrFail();
        Storage::disk('public')->assertExists($post->image);
    }

    public static function rejectedImageFormats(): array
    {
        return [
            'pdf' => [UploadedFile::fake()->create('file.pdf', 100, 'application/pdf')],
            'txt' => [UploadedFile::fake()->create('file.txt', 100, 'text/plain')],
            'gif' => [UploadedFile::fake()->create('photo.gif', 100, 'image/gif')],
        ];
    }

    #[DataProvider('rejectedImageFormats')]
    public function test_store_rejects_invalid_image_format(UploadedFile $file): void
    {
        Storage::fake('public');

        $this->post(route('posts.store'), [
            'title'       => 'Bad Image Post',
            'description' => 'Invalid image.',
            'image'       => $file,
        ])->assertSessionHasErrors('image');

        $this->assertDatabaseCount('posts', 0);
        Storage::disk('public')->assertDirectoryEmpty('images');
    }

    // =========================================================================
    // Edit page
    // =========================================================================

    public function test_edit_page_returns_ok_and_prepopulates_data(): void
    {
        $post = Post::factory()->create(['title' => 'Existing Title']);

        $this->get(route('posts.edit', $post))
            ->assertOk()
            ->assertSee('Existing Title');
    }

    // =========================================================================
    // Update — title uniqueness (matrix B)
    // =========================================================================

    public function test_update_keeping_own_title_succeeds(): void
    {
        $post = Post::factory()->create(['title' => 'My Title']);

        $this->put(route('posts.update', $post), [
            'title'       => 'My Title',
            'description' => 'Changed description.',
        ])->assertRedirect(route('posts.index'))->assertSessionHas('success');

        $this->assertDatabaseHas('posts', ['id' => $post->id, 'title' => 'My Title']);
    }

    public function test_update_to_new_unique_title_succeeds(): void
    {
        $post = Post::factory()->create(['title' => 'Old Title']);

        $this->put(route('posts.update', $post), [
            'title'       => 'New Unique Title',
            'description' => 'Same description.',
        ])->assertRedirect(route('posts.index'));

        $this->assertDatabaseHas('posts', ['id' => $post->id, 'title' => 'New Unique Title']);
    }

    public function test_update_to_another_posts_title_is_rejected(): void
    {
        Post::factory()->create(['title' => 'Taken By Another']);
        $post = Post::factory()->create(['title' => 'Original Title']);

        $this->put(route('posts.update', $post), [
            'title'       => 'Taken By Another',
            'description' => 'Conflict.',
        ])->assertSessionHasErrors('title');

        $this->assertDatabaseHas('posts', ['id' => $post->id, 'title' => 'Original Title']);
    }

    public function test_update_submitting_same_title_value_succeeds(): void
    {
        $post = Post::factory()->create(['title' => 'Unchanged Title']);

        $this->put(route('posts.update', $post), [
            'title'       => 'Unchanged Title',
            'description' => 'Updated description.',
        ])->assertSessionHasNoErrors();
    }

    public function test_update_same_title_different_case_succeeds(): void
    {
        // The post owns this title — submitting a casing variant of its own
        // title should not trigger a uniqueness error against itself.
        $post = Post::factory()->create(['title' => 'Cased Title']);

        $this->put(route('posts.update', $post), [
            'title'       => 'cased title',
            'description' => 'Lower case variant of own title.',
        ])->assertSessionHasNoErrors();
    }

    public function test_update_does_not_affect_other_posts(): void
    {
        $postA = Post::factory()->create(['title' => 'Post A']);
        $postB = Post::factory()->create(['title' => 'Post B']);

        $this->put(route('posts.update', $postA), [
            'title'       => 'Post A Updated',
            'description' => 'Changed.',
        ])->assertRedirect(route('posts.index'));

        $this->assertDatabaseHas('posts', ['id' => $postB->id, 'title' => 'Post B']);
    }

    public function test_update_trims_whitespace_from_title(): void
    {
        $post = Post::factory()->create(['title' => 'Original']);

        $this->put(route('posts.update', $post), [
            'title'       => '  Trimmed Update  ',
            'description' => 'Should trim.',
        ])->assertRedirect(route('posts.index'));

        $this->assertDatabaseHas('posts', ['id' => $post->id, 'title' => 'Trimmed Update']);
    }

    // =========================================================================
    // Database integrity
    // =========================================================================

    public function test_direct_db_insert_of_duplicate_title_is_rejected(): void
    {
        Post::factory()->create(['title' => 'Unique Post']);

        $this->expectException(\Illuminate\Database\QueryException::class);

        DB::table('posts')->insert([
            'title'       => 'Unique Post',
            'description' => 'Direct insert bypass.',
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);
    }

    public function test_sequential_duplicate_creation_second_fails_at_db_level(): void
    {
        // Simulates two near-simultaneous requests: first succeeds, second is
        // caught by the unique constraint even if validation somehow passed.
        DB::table('posts')->insert([
            'title'       => 'Race Title',
            'description' => 'First.',
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);

        $this->expectException(\Illuminate\Database\QueryException::class);

        DB::table('posts')->insert([
            'title'       => 'Race Title',
            'description' => 'Second.',
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);
    }

    // =========================================================================
    // Update — image regression (matrix E)
    // =========================================================================

    public function test_update_without_new_image_retains_existing_image(): void
    {
        Storage::fake('public');

        $imagePath = 'images/old.jpg';
        Storage::disk('public')->put($imagePath, 'dummy');
        $post = Post::factory()->create(['title' => 'Old Title', 'image' => $imagePath]);

        $this->put(route('posts.update', $post), [
            'title'       => 'Updated Title',
            'description' => 'Updated description.',
        ])->assertRedirect(route('posts.index'))->assertSessionHas('success');

        $post->refresh();
        $this->assertSame($imagePath, $post->image);
        Storage::disk('public')->assertExists($imagePath);
    }

    public function test_update_with_new_image_replaces_old_image(): void
    {
        Storage::fake('public');

        $oldPath = 'images/old.jpg';
        Storage::disk('public')->put($oldPath, 'dummy');
        $post = Post::factory()->create(['image' => $oldPath]);

        $this->put(route('posts.update', $post), [
            'title'       => $post->title,
            'description' => $post->description,
            'image'       => UploadedFile::fake()->create('new.jpg', 100, 'image/jpeg'),
        ])->assertRedirect(route('posts.index'));

        $post->refresh();
        $this->assertNotSame($oldPath, $post->image);
        Storage::disk('public')->assertExists($post->image);
        Storage::disk('public')->assertMissing($oldPath);
    }

    public function test_update_remove_image_sets_path_to_null(): void
    {
        Storage::fake('public');

        $imagePath = 'images/removable.jpg';
        Storage::disk('public')->put($imagePath, 'dummy');
        $post = Post::factory()->create(['image' => $imagePath]);

        $this->put(route('posts.update', $post), [
            'title'        => $post->title,
            'description'  => $post->description,
            'remove_image' => '1',
        ])->assertRedirect(route('posts.index'));

        $post->refresh();
        $this->assertNull($post->image);
        Storage::disk('public')->assertMissing($imagePath);
    }

    public function test_update_replacement_takes_priority_over_remove_image_flag(): void
    {
        Storage::fake('public');

        $oldPath = 'images/old.jpg';
        Storage::disk('public')->put($oldPath, 'dummy');
        $post = Post::factory()->create(['image' => $oldPath]);

        $this->put(route('posts.update', $post), [
            'title'        => $post->title,
            'description'  => $post->description,
            'image'        => UploadedFile::fake()->create('replacement.jpg', 100, 'image/jpeg'),
            'remove_image' => '1',
        ])->assertRedirect(route('posts.index'));

        $post->refresh();
        // New image stored, old image removed, path is not null.
        $this->assertNotNull($post->image);
        $this->assertNotSame($oldPath, $post->image);
        Storage::disk('public')->assertExists($post->image);
        Storage::disk('public')->assertMissing($oldPath);
    }

    public function test_update_cleans_up_new_image_when_database_update_fails(): void
    {
        Storage::fake('public');

        $oldPath = 'images/old.jpg';
        Storage::disk('public')->put($oldPath, 'dummy');
        $post = Post::factory()->create(['image' => $oldPath]);

        // Rename the table so the UPDATE statement throws, simulating a DB failure.
        DB::statement('ALTER TABLE posts RENAME TO posts_backup');

        try {
            $this->withoutExceptionHandling()->put(route('posts.update', $post->id), [
                'title'       => 'New Title',
                'description' => 'New description.',
                'image'       => UploadedFile::fake()->create('new.jpg', 100, 'image/jpeg'),
            ]);
        } catch (\Throwable $e) {
            // Expected — controller re-throws after cleanup.
        }

        DB::statement('ALTER TABLE posts_backup RENAME TO posts');

        Storage::disk('public')->assertExists($oldPath);

        $allFiles = Storage::disk('public')->allFiles('images');
        $orphans  = array_filter($allFiles, fn ($f) => $f !== $oldPath);
        $this->assertEmpty($orphans, 'Orphaned new image was not cleaned up after DB failure.');
    }

    public function test_failed_title_validation_does_not_touch_images(): void
    {
        Storage::fake('public');

        $imagePath = 'images/safe.jpg';
        Storage::disk('public')->put($imagePath, 'dummy');

        Post::factory()->create(['title' => 'Already Taken']);
        $post = Post::factory()->create(['image' => $imagePath]);

        // Submit a duplicate title alongside a new image — validation must fail
        // before any image is stored or deleted.
        $this->put(route('posts.update', $post), [
            'title'       => 'Already Taken',
            'description' => 'Should fail.',
            'image'       => UploadedFile::fake()->create('new.jpg', 100, 'image/jpeg'),
        ])->assertSessionHasErrors('title');

        // Old image is untouched.
        Storage::disk('public')->assertExists($imagePath);

        // No new image was stored.
        $allFiles = Storage::disk('public')->allFiles('images');
        $newFiles = array_filter($allFiles, fn ($f) => $f !== $imagePath);
        $this->assertEmpty($newFiles, 'A new image was stored despite validation failure.');

        // DB record unchanged.
        $this->assertDatabaseHas('posts', ['id' => $post->id, 'image' => $imagePath]);
    }

    public function test_failed_title_validation_on_store_does_not_store_image(): void
    {
        Storage::fake('public');

        Post::factory()->create(['title' => 'Duplicate']);

        $this->post(route('posts.store'), [
            'title'       => 'Duplicate',
            'description' => 'Should fail.',
            'image'       => UploadedFile::fake()->create('photo.jpg', 100, 'image/jpeg'),
        ])->assertSessionHasErrors('title');

        $this->assertDatabaseCount('posts', 1);
        Storage::disk('public')->assertDirectoryEmpty('images');
    }

    // =========================================================================
    // Destroy
    // =========================================================================

    public function test_destroy_deletes_post_without_image(): void
    {
        $post = Post::factory()->create(['image' => null]);

        $this->delete(route('posts.destroy', $post))
            ->assertRedirect(route('posts.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
    }

    public function test_destroy_deletes_post_and_its_image(): void
    {
        Storage::fake('public');

        $imagePath = 'images/to-delete.jpg';
        Storage::disk('public')->put($imagePath, 'dummy');
        $post = Post::factory()->create(['image' => $imagePath]);

        $this->delete(route('posts.destroy', $post))
            ->assertRedirect(route('posts.index'));

        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
        Storage::disk('public')->assertMissing($imagePath);
    }

    public function test_destroy_handles_missing_image_file_gracefully(): void
    {
        Storage::fake('public');

        $post = Post::factory()->create(['image' => 'images/ghost.jpg']);

        $this->delete(route('posts.destroy', $post))
            ->assertRedirect(route('posts.index'));

        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
    }
}
