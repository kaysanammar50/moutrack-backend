<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHikerManifestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hiker_manifests', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_general_ci';
            
            $table->bigInteger('id', true);

            $table->integer('user_id'); 
            $table->bigInteger('gunung_id'); 
            $table->bigInteger('jalur_id')->nullable(); 
            
            $table->string('booking_code')->unique();
            $table->dateTime('check_in_at')->nullable();
            $table->dateTime('check_out_at')->nullable();
            $table->dateTime('expected_return_at');
            $table->enum('status', ['booked', 'hiking', 'completed', 'overdue'])->default('booked');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id_user')->on('users')->onDelete('cascade');
            $table->foreign('gunung_id')->references('id')->on('gunungs')->onDelete('cascade');
            $table->foreign('jalur_id')->references('id')->on('jalurs')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::dropIfExists('hiker_manifests');
    }
}
