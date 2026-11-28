<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddGroupSizeAndEmergencyContactToHikerManifestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('hiker_manifests', function (Blueprint $table) {
            $table->integer('group_size')->default(1)->after('booking_code');
            $table->string('emergency_contact')->nullable()->after('group_size');
        });
    }

    public function down()
    {
        Schema::table('hiker_manifests', function (Blueprint $table) {
            $table->dropColumn(['group_size', 'emergency_contact']);
        });
    }
}
