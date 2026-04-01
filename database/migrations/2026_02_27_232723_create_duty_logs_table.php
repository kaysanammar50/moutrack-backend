<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDutyLogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('duty_logs', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id'); // Match users.id_user (int)
            $table->bigInteger('gunung_id'); // Match gunungs.id (bigint)
            $table->enum('shift_type', ['morning', 'afternoon', 'night', 'emergency'])->default('morning');
            $table->text('notes')->comment('Summary of duty events and status');
            $table->integer('handover_to_user_id')->nullable()->comment('Officer receiving the handover');
            $table->string('weather_status')->nullable()->comment('General weather during shift');
            $table->integer('hiker_count_active')->default(0);
            $table->timestamps();

            $table->foreign('user_id')->references('id_user')->on('users')->onDelete('cascade');
            $table->foreign('gunung_id')->references('id')->on('gunungs')->onDelete('cascade');
            $table->foreign('handover_to_user_id')->references('id_user')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('duty_logs');
    }
}
