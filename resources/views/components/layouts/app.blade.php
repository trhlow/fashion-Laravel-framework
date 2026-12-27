@props(['title'])
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} – {{ config('app.name') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/brand/favicon.svg') }}">
    {{-- Dùng asset() để font vẫn tải được khi chạy trong thư mục con, ví dụ /VORA/public --}}
    <style>
        @font-face { font-family: 'Inter'; font-weight: 400; font-display: swap; src: url('{{ asset('fonts/inter/Inter_400Regular.ttf') }}') format('truetype'); }
        @font-face { font-family: 'Inter'; font-weight: 700; font-display: swap; src: url('{{ asset('fonts/inter/Inter_700Bold.ttf') }}') format('truetype'); }
        @font-face { font-family: 'Manrope'; font-weight: 700; font-display: swap; src: url('{{ asset('fonts/manrope/Manrope_700Bold.ttf') }}') format('truetype'); }
    </style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-white font-sans text-ink antialiased">
    <x-site-header />

    @if (session('status'))
        <p role="status" class="border-b border-line bg-surface px-4 py-3 text-center text-sm">{{ session('status') }}</p>
    @endif

    <main class="flex-1">
        {{ $slot }}
    </main>

    <x-site-footer />
</body>
</html>
