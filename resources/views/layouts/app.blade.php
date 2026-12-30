<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PT. Nafal Global Nusantara — Sistem Penerbitan Buku')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        serif: ['Fraunces', 'ui-serif', 'Georgia', 'serif'],
                    },
                    colors: {
                        paper: '#FAF7F0',
                        sand: '#F2EDE1',
                        line: '#E6DFCF',
                        forest: {
                            50: '#F1F7F3', 100: '#DCEBE1', 200: '#B9D6C4', 300: '#8DBBA0', 400: '#5E9C79',
                            500: '#3C7F5B', 600: '#2D6648', 700: '#25523B', 800: '#1D4231', 900: '#142F24',
                        },
                        gold: {
                            50: '#FBF6E9', 100: '#F5EAC9', 200: '#EBD48F', 300: '#E0BD5E', 400: '#D4A93C',
                            500: '#B98A1E', 600: '#96700F',
                        },
                    },
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        summary::-webkit-details-marker { display: none; }
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #D8CFB8; border-radius: 9999px; }
        ::-webkit-scrollbar-thumb:hover { background: #B9AD8E; }
    </style>
    @stack('head')
</head>
<body class="bg-paper text-stone-800 min-h-screen flex flex-col antialiased selection:bg-gold-200 selection:text-forest-900">
    @yield('content')

    @if (session('success'))
        <div id="toast-success" class="fixed bottom-5 right-5 flex items-center gap-2.5 bg-forest-900 text-white pl-3.5 pr-4 py-3 rounded-xl shadow-xl text-sm font-medium z-[60]">
            <span class="w-5 h-5 rounded-full bg-gold-400 text-forest-900 flex items-center justify-center text-xs font-bold">✓</span>
            <span>{{ session('success') }}</span>
        </div>
        <script>setTimeout(() => document.getElementById('toast-success')?.remove(), 4200);</script>
    @endif

    @php $pesanError = session('error') ?? ($errors->hasBag('revisi') ? $errors->getBag('revisi')->first() : null); @endphp
    @if ($pesanError)
        <div id="toast-error" class="fixed bottom-5 right-5 flex items-center gap-2.5 bg-forest-900 text-white pl-3.5 pr-4 py-3 rounded-xl shadow-xl text-sm font-medium z-[60] max-w-sm">
            <span class="w-5 h-5 shrink-0 rounded-full bg-rose-400 text-forest-900 flex items-center justify-center text-xs font-bold">!</span>
            <span>{{ $pesanError }}</span>
        </div>
        <script>setTimeout(() => document.getElementById('toast-error')?.remove(), 6000);</script>
    @endif

    @stack('scripts')
</body>
</html>
