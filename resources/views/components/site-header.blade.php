{{-- Mục nào chưa có trang thì để <span>/disabled; khi có route thì đổi thành <a href="{{ route(...) }}"> --}}
@php($pending = ['Hàng mới', 'Danh mục', 'Phụ kiện'])

<header class="relative border-b border-line">
    <div class="site-container flex h-20 items-center gap-4 lg:grid lg:grid-cols-[1fr_auto_1fr] lg:gap-8">
        <details data-dropdown class="lg:hidden">
            <summary class="flex size-11 cursor-pointer list-none items-center justify-center rounded-md focus-visible:outline-2 focus-visible:outline-brand [&::-webkit-details-marker]:hidden">
                <img src="{{ asset('images/icons/menu.svg') }}" alt="Mở hoặc đóng menu" class="size-6">
            </summary>
            <nav aria-label="Menu điện thoại" class="absolute inset-x-0 top-full z-10 flex flex-col border-y border-line bg-white px-6 py-2 font-bold">
                <a href="{{ url('/') }}" class="py-3">Trang chủ</a>
                <a href="{{ route('cart.index') }}" class="py-3">Giỏ hàng</a>
                @foreach ($pending as $item)
                    <span class="py-3 text-muted" title="Sắp ra mắt">{{ $item }}</span>
                @endforeach
            </nav>
        </details>

        <a href="{{ url('/') }}" class="shrink-0 justify-self-start">
            <img src="{{ asset('images/brand/logo.png') }}" alt="{{ config('app.name') }}" width="120" height="40">
        </a>

        <nav aria-label="Menu chính" class="hidden items-center gap-8 text-sm font-bold uppercase lg:flex">
            <a href="{{ url('/') }}" class="hover:text-brand">Trang chủ</a>
            @foreach ($pending as $item)
                <span class="text-muted" title="Sắp ra mắt">{{ $item }}</span>
            @endforeach
        </nav>

        <div class="ml-auto flex items-center gap-2 text-sm font-bold lg:gap-3">
            <input type="search" disabled placeholder="Tìm sản phẩm…" aria-label="Tìm sản phẩm" title="Sắp ra mắt"
                class="hidden h-11 w-44 rounded-md bg-surface px-4 font-normal placeholder:text-muted xl:block">

            @auth
                <details data-dropdown class="relative">
                    <summary class="flex size-11 cursor-pointer list-none items-center justify-center rounded-md border border-line hover:border-ink focus-visible:outline-2 focus-visible:outline-brand [&::-webkit-details-marker]:hidden">
                        <img src="{{ asset('images/icons/customer.svg') }}" alt="Tài khoản" class="size-6">
                    </summary>
                    <div class="absolute right-0 top-full z-20 mt-2 w-48 rounded-md border border-line bg-white py-2 shadow-lg">
                        <p class="truncate border-b border-line px-4 pb-2 font-normal text-muted">{{ auth()->user()->name }}</p>
                        <a href="{{ route('profile.edit') }}" class="block px-4 py-3 hover:bg-surface">Tài khoản của tôi</a>
                        <a href="{{ route('orders.index') }}" class="block px-4 py-3 hover:bg-surface">Đơn hàng của tôi</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full cursor-pointer px-4 py-3 text-left hover:bg-surface">Đăng xuất</button>
                        </form>
                    </div>
                </details>
            @else
                <a href="{{ route('login') }}" class="flex size-11 items-center justify-center rounded-md border border-line hover:border-ink focus-visible:outline-2 focus-visible:outline-brand">
                    <img src="{{ asset('images/icons/customer.svg') }}" alt="Đăng nhập" class="size-6">
                </a>
            @endauth

            <a href="{{ route('cart.index') }}" class="hidden h-11 items-center rounded-md bg-ink px-5 text-white sm:flex">Giỏ hàng</a>
        </div>
    </div>
</header>
