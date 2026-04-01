<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGunungGearTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('gunung_gear', function (Blueprint $table) {
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_general_ci';
            $table->id();
            $table->unsignedBigInteger('gunung_id');
            $table->unsignedBigInteger('gear_id');
            $table->string('status')->default('Wajib'); // Wajib, Opsional
            $table->text('catatan_khusus')->nullable();
            $table->timestamps();

            // $table->foreign('gunung_id')->references('id')->on('gunungs')->onDelete('cascade');
            // $table->foreign('gear_id')->references('id')->on('gears')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('gunung_gear');
    }
}
