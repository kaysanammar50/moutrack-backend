<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGuidesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('guides', function (Blueprint $table) {
              $table->unsignedBigInteger('gunung_id');
            $table->foreign('gunung_id')->references('id')->on('gunungs')->onDelete('cascade');
            
            $table->string('nama');          // nama guide
            $table->string('no_hp');         // kontak guide
            $table->text('deskripsi')->nullable(); // deskripsi singkat
            $table->decimal('tarif', 10, 2)->nullable(); // tarif guide, format angka desimal

            $table->timestamps(); // created_at & updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guides');
    }
}
