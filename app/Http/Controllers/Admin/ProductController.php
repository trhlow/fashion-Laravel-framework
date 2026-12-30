<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $request->validate(['q' => 'nullable|string|max:120', 'category' => 'nullable|integer', 'active' => 'nullable|boolean']);
        $products = Product::with(['category', 'variants'])
            ->when($request->filled('q'), function ($q) use ($request) {
                $like = '%'.addcslashes($request->q, '%_\\').'%';
                $q->where(fn ($q) => $q->where('name', 'like', $like)->orWhereHas('variants', fn ($v) => $v->where('sku', 'like', $like)));
            })
            ->when($request->filled('category'), fn ($q) => $q->where('category_id', $request->integer('category')))
            ->when($request->filled('active'), fn ($q) => $q->where('is_active', $request->boolean('active')))
            ->latest('id')->paginate(10)->withQueryString();

        return view('admin.products.index', ['products' => $products, 'categories' => Category::with('parent')->get()]);
    }

    public function create()
    {
        return $this->edit(new Product(['is_active' => true]));
    }

    public function edit(Product $product)
    {
        return view('admin.products.edit', [
            'product' => $product->load('variants', 'images'),
            'categories' => Category::with('parent')->get(),
            'brands' => Brand::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        return $this->update($request, new Product);
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => 'required|string|max:200', 'description' => 'nullable|string|max:10000',
            'category_id' => 'required|integer|exists:categories,id', 'brand_id' => 'nullable|integer|exists:brands,id',
            'is_active' => 'sometimes|boolean', 'is_featured' => 'sometimes|boolean',
            'photos' => 'sometimes|array|max:8', 'photos.*' => 'image|mimes:jpg,jpeg,png,webp|max:4096',
            'remove' => 'sometimes|array', 'remove.*' => 'integer', 'cover' => 'nullable|integer',
            'variants' => 'required|array|min:1|max:80',
            'variants.*.id' => 'nullable|integer|distinct',
            'variants.*.sku' => 'required|string|max:100|distinct:ignore_case',
            'variants.*.color' => 'required|string|max:50',
            'variants.*.size' => 'required|string|max:20',
            'variants.*.price' => 'required|integer|min:1|max:4294967295',
            'variants.*.sale_price' => 'nullable|integer|min:0|lt:variants.*.price',
            'variants.*.stock' => 'required|integer|min:0|max:4294967295',
            'variants.*.original' => 'nullable|integer',
            'variants.*.is_active' => 'sometimes|boolean',
        ], ['variants.*.sale_price.lt' => 'Giá ưu đãi phải thấp hơn giá gốc.',
            'variants.*.sku.distinct' => 'Mã SKU không được trùng nhau.',
            'variants.required' => 'Cần ít nhất một biến thể.']);
        $uploaded = [];
        try {
            DB::transaction(function () use ($product, $data, $request, &$uploaded) {
                if ($product->exists) {
                    $product = Product::lockForUpdate()->findOrFail($product->id);
                } else {
                    $product->slug = (Str::slug($data['name']) ?: 'san-pham').'-'.Str::lower(Str::random(8));
                }
                $product->fill(Arr::only($data, ['name', 'description', 'category_id', 'brand_id']));
                $product->is_active = $request->boolean('is_active');
                $product->is_featured = $request->boolean('is_featured');
                $product->save();
                $existing = $product->variants()->lockForUpdate()->get()->keyBy('id');
                foreach ($data['variants'] as $row) {
                    $id = $row['id'] ?? null;
                    $variant = $id === null ? $product->variants()->make() : $existing->get($id);
                    if (! $variant || ($variant->exists && (int) ($row['original'] ?? -1) !== $variant->stock)) {
                        throw ValidationException::withMessages(['variants' => 'Biến thể hoặc tồn kho đã thay đổi. Hãy mở lại sản phẩm trước khi lưu.']);
                    }
                    $variant->fill(Arr::only($row, ['sku', 'color', 'size', 'price', 'sale_price', 'stock']));
                    $variant->is_active = (bool) ($row['is_active'] ?? false);
                    $variant->save();
                }
                $product->images()->whereKey($data['remove'] ?? [])->delete();
                $sort = $product->images()->max('sort_order') ?? 0;
                foreach ($request->file('photos', []) as $photo) {
                    $path = $photo->store('products', 'public');
                    if (! $path) {
                        throw ValidationException::withMessages(['photos' => 'Không lưu được ảnh.']);
                    }
                    $uploaded[] = $path;
                    $product->images()->create(['path' => $path, 'sort_order' => ++$sort]);
                }
                $images = $product->images()->get();
                $product->thumbnail = ($images->find($data['cover'] ?? 0) ?? $images->first())?->path;
                $product->save();
            });
        } catch (\Throwable $e) {
            if ($uploaded) {
                Storage::disk('public')->delete($uploaded);
            }
            if ($e instanceof UniqueConstraintViolationException) {
                throw ValidationException::withMessages(['variants' => 'SKU hoặc cặp màu và size đã tồn tại.']);
            }
            throw $e;
        }

        return redirect()->route('admin.products.index')->with('status', 'Đã lưu sản phẩm.');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return back()->with('status', 'Đã xóa mềm sản phẩm. Thông tin đơn cũ vẫn được giữ.');
    }
}
