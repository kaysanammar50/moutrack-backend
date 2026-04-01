<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::dropIfExists('sar_assets');
        Schema::create('sar_assets', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('gunung_id');
            $table->string('name');
            $table->string('type'); // Drone, Medical, Stretcher, Vehicle, Oxygen, etc.
            $table->integer('quantity')->default(1);
            $table->enum('status', ['ready', 'in-use', 'maintenance', 'broken'])->default('ready');
            $table->text('description')->nullable();
            $table->timestamps();

            $table->foreign('gunung_id')->references('id')->on('gunungs')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('sar_assets');
    }
};
