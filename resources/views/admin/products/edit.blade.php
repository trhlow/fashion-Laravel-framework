@php($title = $product->exists ? 'Sửa sản phẩm' : 'Thêm sản phẩm')
<x-layouts.app :admin="true" :$title>
    <div class="site-container py-8">
        <h1 class="mb-6 font-heading text-3xl font-bold">{{ $title }}</h1>
        <x-error-list />
        <form method="POST" enctype="multipart/form-data" class="space-y-6 text-sm" action="{{ $product->exists ? route('admin.products.update',$product) : route('admin.products.store') }}">
            @csrf
            @if ($product->exists) @method('PUT') @endif
            <section class="panel grid gap-5 sm:grid-cols-2">
                <label class="col-span-full">Tên sản phẩm<input class="field" required maxlength="200" name="name" value="{{ old('name',$product->name) }}"></label>
                <label>Danh mục
                    <select name="category_id" class="field" required>
                        <option value="">Chọn danh mục</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id',$product->category_id)==$category->id)>{{ $category->parent?->name }} {{ $category->name }}</option>
                        @endforeach
                    </select>
                </label>
                <label>Thương hiệu
                    <select name="brand_id" class="field">
                        <option value="">Không có</option>
                        @foreach ($brands as $brand)<option value="{{ $brand->id }}" @selected(old('brand_id',$product->brand_id)==$brand->id)>{{ $brand->name }}</option>@endforeach
                    </select>
                </label>
                <label class="col-span-full">Mô tả<textarea class="field h-28 py-3" name="description">{{ old('description',$product->description) }}</textarea></label>
                @foreach (['is_active'=>'Đang kinh doanh','is_featured'=>'Sản phẩm nổi bật'] as $key=>$label)
                    <label><input type="hidden" name="{{ $key }}" value="0"><input type="checkbox" name="{{ $key }}" value="1" @checked(old($key,$product->$key))> {{ $label }}</label>
                @endforeach
                <div class="col-span-full flex flex-wrap gap-5">
                    @foreach ($product->images as $image)
                        <div class="grid gap-2">
                            <img class="w-24 rounded" alt="Ảnh {{ $loop->iteration }}" src="{{ Storage::disk('public')->url($image->path) }}">
                            <label><input type="radio" name="cover" value="{{ $image->id }}" @checked($image->path===$product->thumbnail)> Ảnh bìa</label>
                            <label><input type="checkbox" name="remove[]" value="{{ $image->id }}"> Gỡ ảnh</label>
                        </div>
                    @endforeach
                </div>
                <label class="col-span-full">Thêm tối đa 8 ảnh JPG, PNG, WebP (4 MB mỗi ảnh)
                    <input class="mt-2 block w-full file:mr-4 file:cursor-pointer file:rounded file:bg-surface file:p-3" type="file" multiple name="photos[]" accept="image/jpeg,image/png,image/webp">
                </label>
            </section>
            <section class="panel">
                <h2 class="mb-4 text-xl font-bold">Biến thể sản phẩm</h2>
                <div data-variants>
                    @foreach (old('variants',$product->exists ? $product->variants->toArray() : [['is_active'=>true]]) as $i=>$row)
                        @include('admin.products.variant')
                    @endforeach
                </div>
                <template id="variant-template">@include('admin.products.variant',['i'=>'__ROW__','row'=>['is_active'=>true]])</template>
                <button class="btn secondary mt-4" type="button" data-add-variant>+ Thêm biến thể</button>
            </section>
            <div class="flex justify-end gap-3">
                <a class="btn secondary" href="{{ route('admin.products.index') }}">Hủy</a>
                <button class="btn">Lưu sản phẩm</button>
            </div>
        </form>
    </div>
</x-layouts.app>
