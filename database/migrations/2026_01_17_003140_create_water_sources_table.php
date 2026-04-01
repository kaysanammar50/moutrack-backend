<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWaterSourcesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('water_sources', function (Blueprint $table) {
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_general_ci';
            $table->id();
            $table->bigInteger('gunung_id', false, true)->length(20);
            $table->bigInteger('jalur_id', false, true)->length(20)->nullable();
            $table->integer('user_id', false, true)->length(11); // Reporter
            $table->string('nama_lokasi');
            $table->decimal('latitude', 10, 8);
            $table->decimal('longitude', 11, 8);
            $table->enum('status', ['melimpah', 'kecil', 'kering'])->default('melimpah');
            $table->string('foto')->nullable();
            $table->boolean('is_verified')->default(false);
            $table->timestamps();

            // Foreign keys temporarily commented out if needed for migration stability
            // $table->foreign('gunung_id')->references('id')->on('gunungs')->onDelete('cascade');
            // $table->foreign('user_id')->references('id_user')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('water_sources');
    }
}
