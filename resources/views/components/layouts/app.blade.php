@props(['title', 'admin'=>false])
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
    @if ($admin)
        <div class="min-h-screen bg-surface lg:grid lg:grid-cols-[15rem_minmax(0,1fr)]">
            <aside class="bg-ink p-5 text-white">
                <a class="block py-3 font-heading text-xl font-bold tracking-widest" href="{{ route('admin.dashboard') }}">VORA <span class="text-xs tracking-normal">Quản trị</span></a>
                <nav class="mt-3 flex gap-1 overflow-auto whitespace-nowrap lg:grid lg:gap-2">
                    @foreach (['dashboard'=>'Tổng quan','products.index'=>'Sản phẩm','orders.index'=>'Đơn hàng','users.index'=>'Khách hàng','coupons.index'=>'Mã giảm giá','reviews.index'=>'Đánh giá'] as $page=>$label)
                        <a href="{{ route('admin.'.$page) }}" @class(['rounded-md px-4 py-3 text-sm hover:bg-white/10','bg-white/15 font-bold'=>request()->routeIs('admin.'.explode('.',$page)[0].'*') || request()->routeIs('admin.'.$page)])>{{ $label }}</a>
                    @endforeach
                    <a class="px-4 py-3 text-sm" href="{{ route('home') }}">Xem cửa hàng ↗</a>
                </nav>
            </aside>
            <div class="min-w-0">
                <header class="flex justify-end gap-5 border-b border-line bg-white px-6 py-5 text-sm">
                    <strong>{{ auth()->user()->name }}</strong>
                    <form method="POST" action="{{ route('logout') }}">@csrf<button class="cursor-pointer underline">Đăng xuất</button></form>
                </header>
    @else
        <x-site-header />
    @endif

    @if (session('status'))
        <p role="status" class="border-b border-line bg-surface px-4 py-3 text-center text-sm">{{ session('status') }}</p>
    @endif

    <main class="flex-1">
        {{ $slot }}
    </main>

    @if ($admin)
            </div>
        </div>
    @else
        <x-site-footer />
    @endif
</body>
</html>
