<x-layouts.app title="So sánh sản phẩm">
    <div class="site-container py-10">
        <h1 class="mb-6 font-heading text-3xl font-bold">So sánh sản phẩm</h1>
        <div class="grid max-w-5xl grid-cols-2 gap-5 max-sm:flex max-sm:overflow-auto sm:grid-cols-3">
            @forelse ($products as $product)
                <div class="min-w-0 max-sm:min-w-52">
                    <x-product-card :$product />
                    <dl class="mt-4 space-y-3 border-y border-line py-4 text-sm">
                        @foreach (['Màu sắc'=>'color','Kích thước'=>'size'] as $label=>$key)
                            <div><dt class="font-bold">{{ $label }}</dt><dd>{{ $product->variants->where('stock','>',0)->pluck($key)->unique()->join(', ') ?: 'Hết hàng' }}</dd></div>
                        @endforeach
                        <div><dt class="font-bold">Tồn kho</dt><dd>{{ $product->variants->sum('stock') }}</dd></div>
                    </dl>
                    <form method="POST" action="{{ route('compare.toggle',$product) }}">@csrf<button class="cursor-pointer py-3 text-sm underline">Bỏ so sánh</button></form>
                </div>
            @empty
                <p class="col-span-full">Danh sách đang trống.</p>
            @endforelse
        </div>
        <a href="{{ route('products.index') }}" class="btn mt-8">Khám phá sản phẩm</a>
    </div>
</x-layouts.app>
