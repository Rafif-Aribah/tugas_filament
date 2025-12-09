<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->text('specifications')->nullable(); // spesifikasi teknis produk
            $table->decimal('price', 15, 2); // harga produk
            $table->integer('stock')->default(0);
            $table->string('sku')->unique()->nullable(); // Stock Keeping Unit
            $table->string('brand')->nullable(); // merk produk (Dell, HP, Cisco, dll)
            $table->string('model')->nullable(); // model produk
            $table->string('image')->nullable(); // gambar utama produk
            $table->json('images')->nullable(); // multiple images
            $table->enum('condition', ['new', 'refurbished', 'used'])->default('new');
            $table->integer('warranty_months')->default(12); // garansi dalam bulan
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false); // produk unggulan
            $table->integer('views')->default(0); // jumlah view produk
            $table->decimal('weight', 10, 2)->nullable(); // berat untuk shipping (kg)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};