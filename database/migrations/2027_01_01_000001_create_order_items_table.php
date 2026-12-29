<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Phải chạy sau migration product_variants (bước 2.3) và trước migration reviews (bước 5.5).
return new class extends Migration
{
    public function up(): void
    {
        // Bản cũ của file này (2026_12_29_100003) lỗi ở khóa ngoại khi chưa có product_variants
        // và để lại bảng order_items dở dang trên MySQL, nên phải xóa trước khi tạo lại.
        Schema::dropIfExists('order_items');

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->restrictOnDelete();
            $table->foreignId('variant_id')->constrained('product_variants')->restrictOnDelete();
            // Chép lại thông tin lúc mua, sau này sửa sản phẩm không làm đổi đơn cũ.
            $table->string('product_name');
            $table->string('sku');
            $table->string('size');
            $table->string('color');
            $table->unsignedInteger('price');
            $table->unsignedInteger('quantity');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
