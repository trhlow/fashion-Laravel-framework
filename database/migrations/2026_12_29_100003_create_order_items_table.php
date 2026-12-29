<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Phải chạy sau migration product_variants của Dinh (bước 2.3).
// Nếu file của Dinh có ngày muộn hơn thì đổi tên file này trước khi gộp vào main.
return new class extends Migration
{
    public function up(): void
    {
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
