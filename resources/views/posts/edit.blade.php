@extends('layouts.app')

@section('title', __('ui.Edit Post'))

@section('content')

    {{-- Back link --}}
    <a href="{{ route('posts.index') }}" class="inline-flex items-center gap-1.5 text-sm text-slate-500 hover:text-slate-700 mb-6 transition-colors">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
        </svg>
        {{ __('ui.Back to posts') }}
    </a>

    <div class="max-w-2xl">
        <div class="mb-7">
            <h1 class="text-3xl font-bold text-slate-900 tracking-tight">{{ __('ui.Edit Post') }}</h1>
            <p dir="ltr" class="mt-1 text-slate-500 truncate">{{ $post->title }}</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-8">
            <form action="{{ route('posts.update', $post) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')
                @include('posts._form', ['submitLabel' => __('ui.Save Changes')])
            </form>
        </div>
    </div>

@endsection
