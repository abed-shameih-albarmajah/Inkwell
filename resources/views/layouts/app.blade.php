<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', __('ui.Inkwell')) — {{ __('ui.Inkwell') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11" defer></script>
</head>
<body class="bg-slate-50 text-slate-900 antialiased min-h-screen flex flex-col">

    {{-- Nav --}}
    <header class="bg-white border-b border-slate-200 sticky top-0 z-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">

                {{-- Brand --}}
                <a href="{{ route('posts.index') }}" class="flex items-center gap-2 group">
                    <div class="w-8 h-8 rounded-lg bg-violet-600 flex items-center justify-center shadow-sm group-hover:bg-violet-700 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487 18.549 2.8a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.863 4.487Zm0 0L19.5 7.125" />
                        </svg>
                    </div>
                    <span class="text-lg font-bold text-slate-900 tracking-tight">{{ __('ui.Inkwell') }}</span>
                </a>

                {{-- Nav action --}}
                <div class="flex items-center gap-2">
                <a href="{{ route('posts.create') }}"
                   class="inline-flex items-center gap-2 bg-violet-600 hover:bg-violet-700 text-white text-sm font-semibold px-4 py-2 rounded-lg shadow-sm transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    {{ __('ui.Write Post') }}
                </a>
                <form method="POST" action="{{ route('language') }}">
                    @csrf
                    <input type="hidden" name="locale" value="{{ app()->getLocale() === 'ar' ? 'en' : 'ar' }}">
                    <button type="submit" aria-label="Switch language" class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3.5 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-violet-300 hover:bg-violet-50 hover:text-violet-700 focus:outline-none focus:ring-2 focus:ring-violet-500 focus:ring-offset-2">
                        <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-violet-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m10.5 21 5.25-11.25L21 21m-12-3h12M3 5.25h12M9 3v2.25m-.75 0a12.75 12.75 0 0 0 6.75 9.75M15 5.25c-.75 4.5-4.5 8.25-9 9.75" /></svg>
                        <span>{{ __('ui.Switch language') }}</span>
                    </button>
                </form>
                </div>
            </div>
        </div>
    </header>

    {{-- Flash message --}}
    @if (session('success'))
        <div class="bg-emerald-50 border-b border-emerald-200">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex items-center gap-3 text-emerald-800 text-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
        </div>
    @endif

    {{-- Page content --}}
    <main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-10">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="border-t border-slate-200 mt-auto">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-5 flex items-center justify-between text-xs text-slate-400">
            <span>© {{ date('Y') }} Inkwell</span>
            <span>{{ __('ui.Built with Laravel & Tailwind CSS') }}</span>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('[data-delete-form]').forEach(function (btn) {
                btn.addEventListener('click', function (e) {
                    e.preventDefault();
                    const form = btn.closest('form');

                    Swal.fire({
                        title: '{{ __('ui.swal_title') }}',
                        text: '{{ __('ui.swal_text') }}',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: '{{ __('ui.swal_confirm') }}',
                        cancelButtonText: '{{ __('ui.swal_cancel') }}',
                        confirmButtonColor: '#e11d48',
                        cancelButtonColor: '#64748b',
                        reverseButtons: true,
                        focusCancel: true,
                        customClass: {
                            popup:         'rounded-2xl shadow-xl',
                            title:         'text-slate-900 font-bold text-lg',
                            htmlContainer: 'text-slate-500 text-sm',
                            confirmButton: 'rounded-lg px-4 py-2 text-sm font-semibold',
                            cancelButton:  'rounded-lg px-4 py-2 text-sm font-semibold',
                        },
                    }).then(function (result) {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>
</body>
</html>
