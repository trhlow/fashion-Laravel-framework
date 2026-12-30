<x-layouts.app :admin="true" title="Quản lý sản phẩm">
    <div class="site-container space-y-6 py-8">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h1 class="font-heading text-3xl font-bold">Quản lý sản phẩm ({{ $products->total() }})</h1>
            <a class="btn" href="{{ route('admin.products.create') }}">+ Thêm sản phẩm</a>
        </div>
        <x-error-list />
        <form class="grid gap-3 md:grid-cols-2 xl:grid-cols-[2fr_1fr_1fr_auto]">
            <input class="field mt-0" name="q" aria-label="Tìm sản phẩm" placeholder="Tìm tên hoặc mã SKU…" value="{{ request('q') }}">
            <select class="field mt-0" name="category" aria-label="Danh mục">
                <option value="">Mọi danh mục</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->parent?->name }} {{ $category->name }}</option>
                @endforeach
            </select>
            <select class="field mt-0" name="active" aria-label="Trạng thái">
                <option value="">Mọi trạng thái</option>
                <option value="1" @selected(request('active')==='1')>Đang bán</option>
                <option value="0" @selected(request('active')==='0')>Ngừng bán</option>
            </select>
            <button class="btn">Lọc</button>
        </form>
        <div class="panel overflow-auto">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="text-muted"><tr>@foreach (['Sản phẩm','Danh mục','Giá từ','Tồn','Hiển thị','Thao tác'] as $label)<th class="p-3">{{ $label }}</th>@endforeach</tr></thead>
                <tbody>
                    @forelse ($products as $product)
                        @php($active = $product->variants->where('is_active',true))
                        <tr class="border-t border-line">
                            <td class="p-3 font-bold"><div class="flex items-center gap-3"><img class="w-12 shrink-0 rounded" src="{{ $product->imageUrl() }}" alt="">{{ $product->name }}</div></td>
                            <td class="p-3">{{ $product->category->name }}</td>
                            <td class="p-3">@if ($active->isNotEmpty())<x-money :value="$active->min(fn ($v)=>App\Services\Cart::priceOf($v))" />@else — @endif</td>
                            <td class="p-3">{{ $active->sum('stock') }}</td>
                            <td class="p-3">{{ $product->is_active && $active->isNotEmpty() ? 'Đang bán':'Ngừng bán' }}</td>
                            <td class="p-3">
                                <a class="mr-3 font-bold text-brand" href="{{ route('admin.products.edit',$product) }}">Sửa</a>
                                <form class="inline" method="POST" action="{{ route('admin.products.destroy',$product) }}" onsubmit="return confirm('Xóa sản phẩm này khỏi danh sách?')">
                                    @csrf @method('DELETE')
                                    <button class="cursor-pointer text-red-700">Xóa</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="p-6">Không tìm thấy sản phẩm.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $products->links() }}
    </div>
</x-layouts.app>
