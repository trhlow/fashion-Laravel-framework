<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Review;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => 'nullable|string|max:120', 'category' => 'nullable|string|max:255',
            'size' => 'nullable|string|max:20', 'color' => 'nullable|string|max:50',
            'min' => 'nullable|integer|min:0|max:4294967295', 'max' => 'nullable|integer|min:0|max:4294967295',
            'sort' => 'nullable|in:new,asc,desc', 'sale' => 'nullable|boolean', 'featured' => 'nullable|boolean',
        ]);
        $categories = Category::with('parent')->get();
        $category = $categories->firstWhere('slug', $filters['category'] ?? '');
        $query = Product::active();
        if ($request->filled('category')) {
            abort_unless($category, 404);
            $query->whereIn('category_id', $category->children()->pluck('id')->push($category->id));
        }
        if ($request->filled('q')) {
            $query->where('name', 'like', '%'.addcslashes($filters['q'], '%_\\').'%');
        }
        if ($request->boolean('featured')) {
            $query->where('is_featured', true);
        }
        // Một biến thể phải thỏa tất cả điều kiện, kể cả giá dùng để sắp xếp.
        $match = function ($q) use ($request, $filters) {
            $q->where('is_active', true);
            foreach (['size', 'color'] as $key) {
                if ($request->filled($key)) {
                    $q->where($key, $filters[$key]);
                }
            }
            if ($request->boolean('sale')) {
                $q->whereNotNull('sale_price');
            }
            foreach (['min' => '>=', 'max' => '<='] as $key => $op) {
                if ($request->filled($key)) {
                    $q->whereRaw("COALESCE(sale_price, price) $op ?", [$filters[$key]]);
                }
            }
        };
        $query->withWhereHas('variants', $match);
        if (in_array($filters['sort'] ?? '', ['asc', 'desc'])) {
            $price = ProductVariant::selectRaw('COALESCE(MIN(CASE WHEN stock > 0 THEN COALESCE(sale_price,price) END), MIN(COALESCE(sale_price,price)))')->whereColumn('product_id', 'products.id');
            $match($price);
            $query->orderBy($price, $filters['sort']);
        }
        $products = $query->latest()->latest('id')->paginate(12)->withQueryString();
        $choices = ProductVariant::where('is_active', true)->whereHas('product', fn ($q) => $q->active());
        $sizes = (clone $choices)->distinct()->orderBy('size')->pluck('size');
        $colors = $choices->distinct()->orderBy('color')->pluck('color');

        return view('catalog.index', compact('products', 'categories', 'category', 'sizes', 'colors', 'filters'));
    }

    public function show(Product $product)
    {
        abort_unless($product->is_active, 404);
        $product->load(['category.parent', 'images', 'brand', 'variants' => fn ($q) => $q->where('is_active', true)->orderBy('id')]);
        abort_if($product->variants->isEmpty(), 404);
        $related = Product::published()->where('category_id', $product->category_id)->whereKeyNot($product->id)->limit(4)->get();
        $recent = $this->saved('recent')->reject(fn ($p) => $p->is($product))->take(4);
        session(['recent' => $recent->pluck('id')->prepend($product->id)->all()]);
        $reviews = Review::where('product_id', $product->id)->where('is_approved', true)->latest()->paginate(5)->fragment('reviews');
        $canReview = auth()->check() && Review::eligibleItems($product, auth()->id())->exists();

        return view('catalog.show', compact('product', 'related', 'recent', 'reviews', 'canReview'));
    }

    public function home()
    {
        $groups = [
            'Hàng mới về' => [Product::published()->latest()->latest('id')->limit(4)->get(), ['sort' => 'new']],
            'Sản phẩm nổi bật' => [Product::published()->where('is_featured', true)->limit(4)->get(), ['featured' => 1]],
            'Đang giảm giá' => [Product::active()->withWhereHas('variants', fn ($q) => $q->where('is_active', true)->whereNotNull('sale_price'))->limit(4)->get(), ['sale' => 1]],
        ];

        // Ảnh phối đồ tương ứng với các mẫu trong danh mục VORA.
        $photos = [
            'ao-so-mi-nu-soc-manh' => '01',
            'ao-khoac-denim-nu' => '02',
            'tui-deo-vai-luna' => '03',
        ];
        $looks = Product::active()
            ->whereIn('slug', array_keys($photos))
            ->whereHas('variants', fn ($query) => $query->where('is_active', true))
            ->get(['name', 'slug'])
            ->sortBy(fn ($product) => $photos[$product->slug])
            ->map(fn ($product) => [
                'name' => $product->name,
                'slug' => $product->slug,
                'image' => asset("images/hero/{$photos[$product->slug]}-mobile.webp"),
            ]);

        // Khi ngừng bán một mẫu, lấy ảnh thay thế từ các nhóm đã tải trên trang chủ.
        if ($looks->count() < 3) {
            $other = collect($groups)->flatMap(fn ($group) => $group[0])
                ->whereNotNull('thumbnail')->unique('slug')->whereNotIn('slug', $looks->pluck('slug'))
                ->take(3 - $looks->count())
                ->map(fn ($product) => [
                    'name' => $product->name,
                    'slug' => $product->slug,
                    'image' => $product->imageUrl(),
                ]);
            $looks = $looks->concat($other);
        }

        return view('home', [
            'groups' => $groups,
            'banners' => Banner::active()->get(),
            'categories' => Category::whereNull('parent_id')->get(),
            'looks' => $looks,
        ]);
    }

    public function suggest(Request $request)
    {
        $request->validate(['q' => 'required|string|max:120']);

        return Product::published()->where('name', 'like', '%'.addcslashes($request->q, '%_\\').'%')->limit(5)->get()
            ->map(fn ($p) => ['name' => $p->name, 'url' => route('products.show', $p->slug), 'image' => $p->imageUrl()]);
    }

    private function saved(string $list)
    {
        $ids = session($list, []);

        return Product::published()->whereKey($ids)->get()->sortBy(fn ($p) => array_search($p->id, $ids))->values();
    }

    public function compare()
    {
        return view('catalog.compare', ['products' => $this->saved('compare')]);
    }

    public function toggleCompare(Product $product)
    {
        abort_unless($product->is_active, 404);
        $ids = $this->saved('compare')->pluck('id');
        if ($ids->contains($product->id)) {
            $ids = $ids->diff([$product->id]);
        } elseif ($ids->count() >= 3) {
            return redirect()->route('compare')->with('status', 'Bạn có thể so sánh tối đa 3 sản phẩm.');
        } else {
            $ids->prepend($product->id);
        }
        session(['compare' => $ids->values()->all()]);

        return back()->with('status', 'Đã cập nhật danh sách so sánh.');
    }
}
