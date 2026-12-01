@extends('layouts.app')

@section('title', __('ui.All Posts'))

@section('content')

    {{-- Page header --}}
    <div class="mb-8">
    <h1 class="text-3xl font-bold text-slate-900 tracking-tight">{{ __('ui.All Posts') }}</h1>
        <p class="mt-1 text-slate-500">
            {{ __('ui.posts_published', ['count' => $posts->total()]) }}
        </p>
    </div>

    {{-- Search bar --}}
    <form method="GET" action="{{ route('posts.index') }}" class="mb-8" id="search-form">
        <div class="relative flex items-center gap-2 max-w-xl">
            <div class="relative flex-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 pointer-events-none" id="search-icon" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
                {{-- Spinner (hidden by default) --}}
                <svg id="search-spinner" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-violet-500 animate-spin hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
                <input
                    type="search"
                    name="search"
                    id="search-input"
                    value="{{ $search }}"
                    placeholder="{{ __('ui.Search posts by title…') }}"
                    autocomplete="off"
                    class="w-full pl-9 pr-4 py-2.5 text-sm rounded-xl border border-slate-200 bg-white shadow-sm focus:outline-none focus:ring-2 focus:ring-violet-500 focus:border-transparent transition"
                >
            </div>
            @if ($search)
                <a href="{{ route('posts.index') }}"
                   id="clear-btn"
                   class="text-sm text-slate-500 hover:text-slate-700 px-3 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 transition-colors">
                    {{ __('ui.Clear') }}
                </a>
            @endif
        </div>
    </form>

    <script>
        (function () {
            const input   = document.getElementById('search-input');
            const form    = document.getElementById('search-form');
            const icon    = document.getElementById('search-icon');
            const spinner = document.getElementById('search-spinner');
            let timer;

            input.addEventListener('input', function () {
                clearTimeout(timer);

                // If cleared, navigate immediately
                if (this.value === '') {
                    icon.classList.remove('hidden');
                    spinner.classList.add('hidden');
                    form.submit();
                    return;
                }

                // Show spinner after a short delay so it doesn't flicker on fast typists
                timer = setTimeout(function () {
                    icon.classList.add('hidden');
                    spinner.classList.remove('hidden');
                    form.submit();
                }, 350);
            });
        })();
    </script>

    {{-- Posts grid --}}
    @if ($posts->isEmpty())
        <div class="text-center py-24 bg-white rounded-2xl border border-dashed border-slate-300">
            <div class="w-16 h-16 mx-auto mb-5 rounded-2xl bg-slate-100 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                </svg>
            </div>
            @if ($search)
                <p class="text-slate-700 font-semibold text-lg">{{ __('ui.Not found') }}</p>
                <p class="mt-2 text-sm text-slate-400">
                    {{ __('ui.search_no_matches', ['search' => $search]) }}
                    <a href="{{ route('posts.index') }}" class="text-violet-600 hover:underline font-medium">{{ __('ui.clear the search') }}</a>.
                </p>
            @else
                <p class="text-slate-700 font-semibold text-lg">{{ __('ui.Nothing here yet') }}</p>
                <p class="mt-2 text-sm text-slate-400">{{ __('ui.Be the first to write something.') }}</p>
                <a href="{{ route('posts.create') }}"
                   class="mt-5 inline-flex items-center gap-2 bg-violet-600 hover:bg-violet-700 text-white text-sm font-semibold px-5 py-2.5 rounded-xl shadow-sm transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    {{ __('ui.Write your first post') }}
                </a>
            @endif
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($posts as $post)
                <article class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">

                    {{-- Cover image --}}
                    <div class="relative h-44 bg-slate-100 overflow-hidden">
                        @if ($post->image)
                            <img
                                src="{{ asset('storage/' . $post->image) }}"
                                alt="{{ $post->title }}"
                                class="w-full h-full object-cover"
                            >
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                                </svg>
                                <span class="text-xs text-slate-400">{{ __('ui.No image') }}</span>
                            </div>
                        @endif
                    </div>

                    {{-- Card body --}}
                    <div class="flex flex-col flex-1 p-5">
                        <h2 dir="ltr" class="font-bold text-slate-900 text-base leading-snug line-clamp-2">{{ $post->title }}</h2>
                        <p dir="ltr" class="mt-2 text-sm text-slate-500 line-clamp-3 flex-1">{{ $post->description }}</p>

                        <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between">
                            <span class="text-xs text-slate-400">{{ $post->created_at->diffForHumans() }}</span>

                            <div class="flex items-center gap-1">
                                <a href="{{ route('posts.edit', $post) }}"
                                   class="inline-flex items-center gap-1 text-xs font-semibold text-violet-600 hover:text-violet-800 bg-violet-50 hover:bg-violet-100 px-3 py-1.5 rounded-lg transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z" />
                                    </svg>
                                    {{ __('ui.Edit') }}
                                </a>
                                <form action="{{ route('posts.destroy', $post) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button"
                                            data-delete-form
                                            class="inline-flex items-center gap-1 text-xs font-semibold text-rose-600 hover:text-rose-800 bg-rose-50 hover:bg-rose-100 px-3 py-1.5 rounded-lg transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                        </svg>
                                        {{ __('ui.Delete') }}                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                </article>
            @endforeach
        </div>

        {{-- Pagination --}}
        @if ($posts->hasPages())
            <div class="mt-10">
                {{ $posts->links() }}
            </div>
        @endif
    @endif

@endsection
