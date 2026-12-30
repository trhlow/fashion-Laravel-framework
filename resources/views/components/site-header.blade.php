@php($groups = App\Models\Category::whereNull('parent_id')->with('children')->get())
<header class="sticky top-0 z-20 border-b border-line bg-white">
    <div class="site-container flex h-18 items-center gap-2 sm:h-20 lg:grid lg:grid-cols-[1fr_auto_1fr] lg:gap-4 xl:gap-6">
        <details data-dropdown class="lg:hidden">
            <summary class="grid size-10 cursor-pointer place-items-center"><img src="{{ asset('images/icons/menu.svg') }}" alt="Menu"></summary>
            <nav aria-label="Menu điện thoại" class="absolute inset-x-0 top-full max-h-[80svh] space-y-4 overflow-auto border-y border-line bg-white p-5 shadow-lg">
                <x-search />
                <a class="block font-bold uppercase" href="{{ route('home') }}">Trang chủ</a>
                <a class="block font-bold uppercase" href="{{ route('products.index',['sort'=>'new']) }}">Hàng mới</a>
                <details>
                    <summary class="cursor-pointer font-bold uppercase">Danh mục</summary>
                    <a class="block pt-4" href="{{ route('products.index') }}">Tất cả sản phẩm</a>
                    @foreach ($groups as $group)
                        <details class="pt-4 pl-3">
                            <summary class="cursor-pointer font-bold">{{ $group->name }}</summary>
                            @include('components.category-links')
                        </details>
                    @endforeach
                </details>
                <a class="block font-bold uppercase" href="{{ route('products.index',['category'=>'phu-kien']) }}">Phụ kiện</a>
                <a class="block border-t border-line pt-4" href="{{ route('products.index',['sale'=>1]) }}">Giảm giá</a>
                <a class="block" href="{{ route('compare') }}">So sánh</a>
            </nav>
        </details>
        <a class="justify-self-start" href="{{ route('home') }}"><img class="w-22 sm:w-28" src="{{ asset('images/brand/logo.png') }}" alt="VORA"></a>
        <nav aria-label="Menu chính" class="hidden items-center gap-6 text-sm font-bold uppercase lg:flex min-[69rem]:gap-10 xl:gap-14 2xl:gap-16">
            <a href="{{ route('home') }}">Trang chủ</a>
            <a href="{{ route('products.index',['sort'=>'new']) }}">Hàng mới</a>
            <details data-dropdown>
                <summary class="flex cursor-pointer items-center gap-1">Danh mục <img class="size-4" src="{{ asset('images/icons/down.svg') }}" alt=""></summary>
                <div class="absolute inset-x-0 top-full border-y border-line bg-white shadow-lg">
                    <div class="mx-auto grid max-w-5xl grid-cols-3 gap-8 p-8 normal-case">
                        @foreach ($groups as $group)
                            <div>
                                <h2 class="mb-2 text-base">{{ $group->name }}</h2>
                                @include('components.category-links')
                            </div>
                        @endforeach
                        <div class="col-span-full flex gap-6 border-t border-line pt-4">
                            <a href="{{ route('products.index') }}">Tất cả sản phẩm</a>
                            <a href="{{ route('products.index',['sale'=>1]) }}">Giảm giá</a>
                            <a href="{{ route('compare') }}">So sánh</a>
                        </div>
                    </div>
                </div>
            </details>
            <a href="{{ route('products.index',['category'=>'phu-kien']) }}">Phụ kiện</a>
        </nav>
        <div class="ml-auto flex items-center gap-2 text-sm font-bold lg:w-full lg:max-w-[23.75rem] lg:min-w-0">
            <div class="hidden min-w-0 flex-1 lg:block"><x-search /></div>
            @auth
                <details data-dropdown class="relative">
                    <summary class="flex size-11 cursor-pointer list-none items-center justify-center rounded-md border border-line hover:border-ink focus-visible:outline-2 focus-visible:outline-brand [&::-webkit-details-marker]:hidden">
                        <img src="{{ asset('images/icons/customer.svg') }}" alt="Tài khoản" class="size-6">
                    </summary>
                    <div class="absolute right-0 top-full z-20 mt-2 w-48 rounded-md border border-line bg-white py-2 shadow-lg">
                        <p class="truncate border-b border-line px-4 pb-2 font-normal text-muted">{{ auth()->user()->name }}</p>
                        @if (auth()->user()->isAdmin())<a class="block px-4 py-3 hover:bg-surface" href="{{ route('admin.dashboard') }}">Quản trị</a>@endif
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

            <a href="{{ route('cart.index') }}" data-preview="{{ route('cart.preview') }}" title="Giỏ hàng" class="relative flex size-11 items-center justify-center rounded-md border border-line hover:border-ink focus-visible:outline-2 focus-visible:outline-brand">
                <img src="{{ asset('images/icons/bag.svg') }}" alt="Giỏ hàng" class="size-6">
                <span data-count class="absolute -top-2 -right-2 rounded-full bg-ink px-1.5 text-xs text-white empty:hidden">{{ array_sum(session('cart',[])) ?: '' }}</span>
            </a>
        </div>
    </div>
</header>
<dialog data-panel class="drawer w-[94vw] bg-white p-5 backdrop:bg-black/50 sm:p-8">
    <button type="button" class="sticky top-0 z-10 ml-auto block size-10 cursor-pointer rounded-full bg-surface text-xl" aria-label="Đóng" onclick="this.closest('dialog').close()">×</button>
    <div data-content></div>
</dialog>
