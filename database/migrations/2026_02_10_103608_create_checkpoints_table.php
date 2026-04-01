<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCheckpointsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('checkpoints', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('jalur_id'); // Match signed bigint in jalurs table
            $table->string('nama_checkpoint');
            $table->decimal('latitude', 10, 8);
            $table->decimal('longitude', 11, 8);
            $table->integer('altitude')->nullable(); // in mdpl
            $table->enum('type', ['pos', 'water_source', 'shelter', 'gate', 'peak', 'other'])->default('pos');
            $table->text('description')->nullable();
            
            $table->foreign('jalur_id')->references('id')->on('jalurs')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('checkpoints');
    }
}
