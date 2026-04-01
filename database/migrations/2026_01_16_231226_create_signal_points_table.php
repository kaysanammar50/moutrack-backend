<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSignalPointsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('signal_points', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_general_ci';
            $table->id();
            $table->integer('user_id', false, true)->length(11);
            $table->bigInteger('gunung_id', false, true)->length(20);
            $table->bigInteger('jalur_id', false, true)->length(20)->nullable();
            $table->decimal('latitude', 10, 8);
            $table->decimal('longitude', 11, 8);
            $table->string('provider')->nullable();
            $table->integer('signal_strength')->default(0); // 0-5 bar
            $table->timestamps();
        });

        Schema::table('signal_points', function (Blueprint $table) {
            // $table->foreign('user_id')->references('id_user')->on('users')->onDelete('cascade');
            // $table->foreign('gunung_id')->references('id')->on('gunungs')->onDelete('cascade');
            // $table->foreign('jalur_id')->references('id')->on('jalurs')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('signal_points', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['gunung_id']);
            $table->dropForeign(['jalur_id']);
        });
        Schema::dropIfExists('signal_points');
    }
}
