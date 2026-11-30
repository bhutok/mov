<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Codeflix') — Codeflix</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { theme: { extend: { colors: {
            ink: '#132029', panel: '#142A36', muted: '#a1a1aa', accent: '#1ABC9C'
        }}}}
    </script>
    <style>
        html{background:#08090d;color:#fff;scroll-behavior:smooth}
        body{font-family:Inter,ui-sans-serif,system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif}
        .movie-card{transition:transform .25s ease,filter .25s ease}
        .movie-card:hover{transform:scale(1.055);z-index:5;filter:brightness(1.12)}
        .rating-stars label:has(input:checked),.rating-stars label:has(input:checked)~label{color:#FFC807!important}\n        .line-clamp-2{display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
        .hide-scrollbar::-webkit-scrollbar{display:none}
    </style>
    @stack('styles')
</head>
<body class="min-h-screen bg-[#132029] text-white">
    @include('components.navbar')
    <main class="min-h-[75vh] pt-20">
        @yield('content')
    </main>
    <footer class="border-t border-white/10 px-6 py-8 text-center text-sm text-zinc-500">
        © {{ date('Y') }} Codeflix. Semua hak dilindungi.
    </footer>
    @stack('scripts')
</body>
</html>
