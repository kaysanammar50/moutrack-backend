<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('gear_items', function (Blueprint $table) {
            $table->json('foto_galeri')->nullable()->after('foto_produk');
        });
    }

    public function down(): void
    {
        Schema::table('gear_items', function (Blueprint $table) {
            $table->dropColumn('foto_galeri');
        });
    }
};
