@props(['products','heading','filters'=>null])
@if ($products->isNotEmpty())
<section class="my-12 sm:my-16">
    {{-- Có liên kết "Xem tất cả" (trang chủ) thì tiêu đề nằm giữa, liên kết bên phải; điện thoại xếp dọc. --}}
    <div @class(['mb-6', 'grid justify-items-center gap-2 sm:grid-cols-[1fr_auto_1fr] sm:items-center' => $filters !== null])>
        <h2 @class(['font-heading text-2xl font-bold sm:text-3xl', 'text-center sm:col-start-2' => $filters !== null])>{{ $heading }}</h2>
        @if ($filters !== null)<a class="text-sm underline underline-offset-4 sm:justify-self-end" href="{{ route('products.index',$filters) }}">Xem tất cả</a>@endif
    </div>
    <div class="grid grid-cols-2 gap-x-4 gap-y-8 lg:grid-cols-4 lg:gap-6">
        @foreach ($products as $product)<x-product-card :$product />@endforeach
    </div>
</section>
@endif
