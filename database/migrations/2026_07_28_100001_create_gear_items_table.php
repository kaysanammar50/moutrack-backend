<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gear_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_id')->constrained('gear_categories')->onDelete('cascade');
            $table->string('nama_produk');
            $table->string('brand')->nullable();
            $table->string('slug')->unique();
            $table->decimal('harga_estimasi', 12, 2)->default(0);
            $table->string('foto_produk')->nullable();
            $table->float('rating', 2, 1)->default(5.0);
            $table->text('review_singkat')->nullable();
            $table->text('kelebihan')->nullable();
            $table->text('kekurangan')->nullable();
            $table->string('link_tokopedia')->nullable();
            $table->string('link_shopee')->nullable();
            $table->string('link_tiktok')->nullable(); // TikTok Shop Affiliate
            $table->string('link_official')->nullable();
            $table->string('badge')->nullable(); // e.g. Viral di TikTok, Best Overall
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gear_items');
    }
};
