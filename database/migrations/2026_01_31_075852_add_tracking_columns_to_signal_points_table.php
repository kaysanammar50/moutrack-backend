<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTrackingColumnsToSignalPointsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('signal_points', function (Blueprint $table) {
            $table->integer('altitude')->nullable()->after('longitude');
            $table->integer('accuracy')->nullable()->after('altitude');
            $table->string('status')->default('active')->after('accuracy');
            $table->integer('battery_level')->nullable()->after('status');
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
            $table->dropColumn(['altitude', 'accuracy', 'status', 'battery_level']);
        });
    }
}
