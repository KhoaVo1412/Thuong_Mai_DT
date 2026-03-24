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
        Schema::create('brands', function (Blueprint $table) {
            $table->id();
            $table->string('name');  // Tên thương hiệu, ví dụ: Panasonic
            $table->foreignId('category_id')->constrained()->onDelete('cascade'); // Liên kết với bảng categories
            $table->string('image');
            $table->text('description')->nullable(); // Mô tả về thương hiệu (nếu cần)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('brands');
    }
};
