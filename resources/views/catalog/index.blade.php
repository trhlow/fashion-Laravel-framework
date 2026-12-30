<x-layouts.app title="Sản phẩm">
    <div class="site-container py-8 sm:py-12">
        <div class="mb-8 flex flex-wrap items-baseline gap-3">
            <h1 class="font-heading text-3xl font-bold sm:text-4xl">{{ $category?->name ?? (request()->boolean('sale') ? 'Đang giảm giá' : (request()->boolean('featured') ? 'Sản phẩm nổi bật' : 'Tất cả sản phẩm')) }}</h1>
            <span class="text-sm text-muted">{{ $products->total() }} sản phẩm</span>
        </div>
        <div class="grid items-start gap-7 lg:grid-cols-[15rem_minmax(0,1fr)] xl:gap-10">
            <details class="filters rounded-lg border border-line p-5 lg:border-0 lg:p-0" open>
                <summary class="cursor-pointer font-bold lg:hidden">Bộ lọc và sắp xếp</summary>
                <form class="mt-4 grid gap-5 text-sm lg:mt-0" action="{{ route('products.index') }}">
                    <label>Sắp xếp
                        <select class="field" name="sort">
                            @foreach (['new'=>'Mới nhất','asc'=>'Giá tăng dần','desc'=>'Giá giảm dần'] as $key=>$text)
                                <option value="{{ $key }}" @selected(($filters['sort'] ?? '') === $key)>{{ $text }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label>Tìm kiếm<input type="search" class="field" name="q" maxlength="120" value="{{ $filters['q'] ?? '' }}" placeholder="Tên sản phẩm"></label>
                    <label>Danh mục
                        <select name="category" class="field">
                            <option value="">Tất cả danh mục</option>
                            @foreach ($categories as $item)
                                <option value="{{ $item->slug }}" @selected($category?->is($item))>{{ $item->parent ? $item->parent->name.' / ' : '' }}{{ $item->name }}</option>
                            @endforeach
                        </select>
                    </label>
                    <fieldset>
                        <legend>Khoảng giá (đ)</legend>
                        <div class="flex gap-2">
                            @foreach (['min'=>'Từ','max'=>'Đến'] as $key=>$label)
                                <input class="field min-w-0" type="number" min="0" max="4294967295" aria-label="{{ $label }}" placeholder="{{ $label }}" name="{{ $key }}" value="{{ $filters[$key] ?? '' }}">
                            @endforeach
                        </div>
                    </fieldset>
                    @foreach (['size'=>['Kích thước',$sizes], 'color'=>['Màu sắc',$colors]] as $key=>[$label,$values])
                        <label>{{ $label }}
                            <select name="{{ $key }}" class="field">
                                <option value="">Tất cả</option>
                                @foreach ($values as $value)<option @selected(($filters[$key] ?? '') === $value)>{{ $value }}</option>@endforeach
                            </select>
                        </label>
                    @endforeach
                    @foreach (['sale'=>'Đang giảm giá','featured'=>'Sản phẩm nổi bật'] as $key=>$label)
                        <label class="flex gap-3"><input type="checkbox" name="{{ $key }}" value="1" @checked(request()->boolean($key))>{{ $label }}</label>
                    @endforeach
                    <button class="btn">Áp dụng bộ lọc</button>
                    <a class="text-center underline" href="{{ route('products.index') }}">Xóa bộ lọc</a>
                </form>
            </details>
            <div>
                <div class="grid grid-cols-2 gap-x-4 gap-y-8 md:grid-cols-3 xl:grid-cols-4">
                    @forelse ($products as $product)
                        <x-product-card :$product />
                    @empty
                        <p class="col-span-full bg-surface p-10 text-center">Không tìm thấy sản phẩm. Hãy thử bỏ bớt điều kiện lọc.</p>
                    @endforelse
                </div>
                <div class="mt-10">{{ $products->links() }}</div>
            </div>
        </div>
    </div>
</x-layouts.app>
