<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

// Danh mục, thương hiệu và 50 sản phẩm mẫu. Chạy lại nhiều lần không bị trùng và không ghi đè dữ liệu đã sửa.
class CatalogSeeder extends Seeder
{
    private const CATEGORIES = [
        'nam' => ['Thời trang nam', [
            'nam-ao-thun' => 'Áo thun',
            'nam-ao-so-mi' => 'Áo sơ mi',
            'nam-quan-jeans' => 'Quần jeans',
            'nam-ao-khoac' => 'Áo khoác',
            'nam-do-the-thao' => 'Đồ thể thao',
        ]],
        'nu' => ['Thời trang nữ', [
            'nu-ao-thun' => 'Áo thun',
            'nu-ao-so-mi' => 'Áo sơ mi',
            'nu-quan-jeans' => 'Quần jeans',
            'nu-vay-dam' => 'Váy đầm',
            'nu-ao-khoac' => 'Áo khoác',
            'nu-do-the-thao' => 'Đồ thể thao',
        ]],
        'phu-kien' => ['Phụ kiện', [
            'tui-deo-vai' => 'Túi đeo vai',
            'mu' => 'Mũ',
            'that-lung' => 'Thắt lưng',
        ]],
    ];

    // Danh mục không có ở đây dùng size S, M, L, XL.
    private const SIZES = [
        'nam-quan-jeans' => ['29', '30', '31', '32'],
        'nu-quan-jeans' => ['26', '27', '28', '29'],
        'tui-deo-vai' => ['Freesize'],
        'mu' => ['Freesize'],
        'that-lung' => ['Freesize'],
    ];

    // Danh mục, tên, giá gốc, giá ưu đãi, nổi bật, [ảnh trong images/products => màu]. Ảnh đầu là ảnh đại diện.
    private const PRODUCTS = [
        ['nam-ao-thun', 'Áo thun Basic', 150000, null, true, ['01-ao-thun-basic-den' => 'Đen']],
        ['nam-ao-thun', 'Áo thun Boxy', 210000, null, false, ['02-ao-thun-boxy-kem' => 'Kem']],
        ['nam-ao-thun', 'Áo thun kẻ ngang', 220000, 180000, false, ['03-ao-thun-ke-ngang-soc-xanh' => 'Sọc xanh']],
        ['nam-ao-thun', 'Áo thun túi ngực', 190000, null, false, ['04-ao-thun-tui-nguc-xanh-xo-thom' => 'Xanh xô thơm']],
        ['nam-ao-thun', 'Áo polo Classic', 280000, null, true, ['05-ao-polo-classic-xanh-navy' => 'Xanh navy', '06-ao-polo-classic-be' => 'Be']],
        ['nam-ao-so-mi', 'Áo sơ mi Oxford', 350000, null, true, ['07-so-mi-oxford-trang' => 'Trắng']],
        ['nam-ao-so-mi', 'Áo sơ mi sọc dọc', 340000, 290000, false, ['08-so-mi-soc-doc-soc-xanh' => 'Sọc xanh']],
        ['nam-ao-so-mi', 'Áo sơ mi cổ mở', 320000, null, false, ['09-so-mi-co-mo-kaki' => 'Kaki']],
        ['nam-quan-jeans', 'Quần jeans ống đứng', 450000, null, true, ['10-jeans-ong-dung-xanh-nhat' => 'Xanh nhạt']],
        ['nam-quan-jeans', 'Quần jeans ống rộng', 480000, null, false, ['11-jeans-ong-rong-cham' => 'Chàm']],
        ['nam-quan-jeans', 'Quần jeans slim', 460000, 390000, false, ['12-jeans-slim-den' => 'Đen']],
        ['nam-ao-khoac', 'Áo khoác cổ bẻ', 520000, null, false, ['13-ao-khoac-co-be-kem' => 'Kem']],
        ['nam-ao-khoac', 'Áo khoác denim nam', 590000, null, true, ['14-ao-khoac-denim-nam-xanh' => 'Xanh']],
        ['nam-ao-khoac', 'Áo bomber', 620000, 550000, false, ['15-ao-bomber-den' => 'Đen']],
        ['nam-do-the-thao', 'Quần jogger', 320000, null, false, ['16-quan-jogger-xam-dam' => 'Xám đậm']],
        ['nam-do-the-thao', 'Quần short chạy bộ', 210000, null, false, ['17-quan-short-chay-bo-cobalt' => 'Xanh cobalt']],
        ['nam-do-the-thao', 'Áo tập sát nách', 180000, null, false, ['18-ao-tap-sat-nach-xanh-navy' => 'Xanh navy']],
        ['nu-ao-thun', 'Áo thun ôm nữ', 160000, null, true, ['19-ao-thun-om-nu-kem' => 'Kem', '20-ao-thun-om-nu-den' => 'Đen']],
        ['nu-ao-thun', 'Áo thun lửng', 170000, null, false, ['21-ao-thun-lung-hong' => 'Hồng']],
        ['nu-ao-thun', 'Áo polo nữ', 260000, null, false, ['22-ao-polo-nu-trang' => 'Trắng']],
        ['nu-ao-thun', 'Áo thun sọc thủy thủ', 220000, 190000, false, ['23-ao-thun-soc-thuy-thu-soc-navy' => 'Sọc navy']],
        ['nu-ao-thun', 'Áo ba lỗ gân', 140000, null, false, ['24-ao-ba-lo-gan-be' => 'Be']],
        ['nu-ao-so-mi', 'Áo sơ mi nữ sọc mảnh', 330000, null, false, ['25-so-mi-nu-soc-manh-soc-xanh' => 'Sọc xanh']],
        ['nu-ao-so-mi', 'Áo sơ mi nữ cổ đức', 320000, null, true, ['26-so-mi-nu-co-duc-trang' => 'Trắng']],
        ['nu-ao-so-mi', 'Áo sơ mi tay bồng', 350000, 299000, false, ['27-so-mi-tay-bong-hong-phan' => 'Hồng phấn']],
        ['nu-quan-jeans', 'Quần jeans nữ ống rộng', 470000, null, true, ['28-jeans-nu-ong-rong-xanh-nhat' => 'Xanh nhạt']],
        ['nu-quan-jeans', 'Quần jeans cạp cao', 450000, null, false, ['29-jeans-cap-cao-den' => 'Đen']],
        ['nu-quan-jeans', 'Quần jeans nữ ống đứng', 450000, 380000, false, ['30-jeans-nu-ong-dung-cham' => 'Chàm']],
        ['nu-vay-dam', 'Đầm midi sát nách', 490000, null, true, ['31-dam-midi-sat-nach-den' => 'Đen']],
        ['nu-vay-dam', 'Đầm tay phồng', 520000, null, false, ['32-dam-tay-phong-kem' => 'Kem']],
        ['nu-vay-dam', 'Đầm sơ mi thắt eo', 510000, 430000, false, ['33-dam-so-mi-that-eo-xanh-nhat' => 'Xanh nhạt']],
        ['nu-vay-dam', 'Chân váy xếp ly', 340000, null, false, ['34-chan-vay-xep-ly-xam-dam' => 'Xám đậm']],
        ['nu-vay-dam', 'Chân váy chữ A', 280000, null, true, ['35-chan-vay-chu-a-be' => 'Be']],
        ['nu-vay-dam', 'Chân váy denim', 320000, null, false, ['36-chan-vay-denim-cham' => 'Chàm']],
        ['nu-ao-khoac', 'Áo khoác denim nữ', 570000, null, false, ['37-ao-khoac-denim-nu-cham' => 'Chàm']],
        ['nu-ao-khoac', 'Blazer dáng ngắn', 650000, 560000, true, ['38-blazer-dang-ngan-kem' => 'Kem']],
        ['nu-ao-khoac', 'Áo trench ngắn', 690000, null, false, ['39-ao-trench-ngan-kaki' => 'Kaki']],
        ['nu-do-the-thao', 'Áo khoác chạy bộ', 420000, null, false, ['40-ao-khoac-chay-bo-tim-nhat' => 'Tím nhạt']],
        ['nu-do-the-thao', 'Quần legging', 290000, null, false, ['41-quan-legging-den' => 'Đen']],
        ['nu-do-the-thao', 'Áo tập nữ', 210000, null, false, ['42-ao-tap-nu-xanh-xo-thom' => 'Xanh xô thơm']],
        ['tui-deo-vai', 'Túi đeo vai Luna', 390000, null, true, ['43-tui-deo-vai-luna-den' => 'Đen']],
        ['tui-deo-vai', 'Túi tote', 250000, null, false, ['44-tui-tote-kem' => 'Kem']],
        ['tui-deo-vai', 'Túi đeo chéo', 360000, 310000, false, ['45-tui-deo-cheo-nau' => 'Nâu']],
        ['mu', 'Mũ lưỡi trai Classic', 160000, null, true, ['46-mu-luoi-trai-classic-cobalt' => 'Xanh cobalt', '48-mu-luoi-trai-classic-den' => 'Đen', '52-mu-luoi-trai-classic-xanh-navy' => 'Xanh navy']],
        ['mu', 'Mũ bucket vành nhỏ', 180000, null, false, ['47-mu-bucket-vanh-nho-kem' => 'Kem']],
        ['that-lung', 'Thắt lưng khóa bạc', 240000, null, false, ['49-that-lung-khoa-bac-den' => 'Đen']],
        ['that-lung', 'Thắt lưng khóa đồng', 240000, null, false, ['50-that-lung-khoa-dong-nau' => 'Nâu']],
        ['that-lung', 'Thắt lưng bản nhỏ', 210000, 170000, false, ['51-that-lung-ban-nho-nau-xam' => 'Nâu xám']],
        ['mu', 'Mũ lưỡi trai Sand', 170000, null, false, ['53-mu-luoi-trai-sand-be' => 'Be']],
        ['mu', 'Mũ bucket vành rộng', 190000, null, false, ['54-mu-bucket-vanh-rong-xanh-reu' => 'Xanh rêu']],
    ];

    public function run(): void
    {
        $categoryIds = $this->seedCategories();
        $brand = Brand::firstOrCreate(['slug' => 'vora'], ['name' => 'VORA']);

        foreach (self::PRODUCTS as $index => [$category, $name, $price, $salePrice, $featured, $images]) {
            $paths = array_map($this->publishImage(...), array_keys($images));

            // withTrashed: sản phẩm mẫu đã xóa mềm thì giữ nguyên, không tạo lại.
            $product = Product::withTrashed()->firstOrCreate(['slug' => Str::slug($name)], [
                'category_id' => $categoryIds[$category],
                'brand_id' => $brand->id,
                'name' => $name,
                'description' => "$name của VORA, thiết kế đơn giản, dễ phối đồ hằng ngày.",
                'thumbnail' => $paths[0],
                'is_featured' => $featured,
            ]);

            if (! $product->wasRecentlyCreated) {
                continue;
            }

            foreach ($paths as $order => $path) {
                $product->images()->create(['path' => $path, 'sort_order' => $order]);
            }

            $this->seedVariants($product, $index + 1, array_values($images), self::SIZES[$category] ?? ['S', 'M', 'L', 'XL'], $price, $salePrice);
        }
    }

    /** @return array<string, int> slug => id */
    private function seedCategories(): array
    {
        $ids = [];

        foreach (self::CATEGORIES as $slug => [$name, $children]) {
            $parent = Category::firstOrCreate(['slug' => $slug], ['name' => $name]);

            foreach ($children as $childSlug => $childName) {
                $ids[$childSlug] = Category::firstOrCreate(
                    ['slug' => $childSlug],
                    ['name' => $childName, 'parent_id' => $parent->id],
                )->id;
            }
        }

        return $ids;
    }

    /**
     * @param  list<string>  $colors
     * @param  list<string>  $sizes
     */
    private function seedVariants(Product $product, int $number, array $colors, array $sizes, int $price, ?int $salePrice): void
    {
        foreach ($colors as $colorIndex => $color) {
            foreach ($sizes as $sizeIndex => $size) {
                ProductVariant::create([
                    'product_id' => $product->id,
                    'sku' => Str::upper(sprintf('VR%02d-%s-%s', $number, Str::slug($color), $size)),
                    'size' => $size,
                    'color' => $color,
                    'price' => $price,
                    'sale_price' => $salePrice,
                    // Tồn kho cố định theo công thức; XL của sản phẩm số lẻ hết hàng để demo trạng thái hết hàng.
                    'stock' => $size === 'XL' && $number % 2 === 1 ? 0 : 5 + ($number * 7 + $colorIndex * 3 + $sizeIndex * 5) % 20,
                ]);
            }
        }
    }

    // Chép ảnh mẫu vào storage/app/public/products, trả về đường dẫn trên disk public.
    private function publishImage(string $file): string
    {
        $path = "products/$file.webp";

        if (! Storage::disk('public')->exists($path)) {
            Storage::disk('public')->put($path, file_get_contents(database_path("seeders/images/$path")));
        }

        return $path;
    }
}
