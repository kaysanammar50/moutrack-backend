<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddEquipmentToHikerManifests extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('hiker_manifests', function (Blueprint $table) {
            $table->json('equipment_list')->nullable()->after('group_size');
            $table->enum('equipment_status', ['pending', 'verified', 'rejected'])->default('pending')->after('equipment_list');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('hiker_manifests', function (Blueprint $table) {
            $table->dropColumn(['equipment_list', 'equipment_status']);
        });
    }
}
