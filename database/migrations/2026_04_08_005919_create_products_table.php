<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->string('name'); // Tên sản phẩm [cite: 18]
        $table->decimal('price', 15, 2); // Giá [cite: 19]
        $table->integer('quantity'); // Số lượng [cite: 20]
        $table->string('image')->nullable(); // Ảnh [cite: 22]
        $table->foreignId('category_id')->constrained()->onDelete('cascade'); // Danh mục [cite: 21]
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
