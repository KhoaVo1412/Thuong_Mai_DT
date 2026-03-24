<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->onDelete('cascade'); // Liên kết với bảng categories
            $table->foreignId('brand_id')->constrained()->onDelete('cascade'); // Liên kết với bảng brands
            $table->string('name');  // Tên sản phẩm
            $table->string('image_main');
            $table->string('slug')->unique();  // Slug để tạo URL
            $table->text('description')->nullable(); // Mô tả sản phẩm
            $table->decimal('price', 10, 2); // Giá sản phẩm
            $table->decimal('price_sale', 10, 2); // Giá sản phẩm giảm giá
            $table->string('status');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
