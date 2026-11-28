<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTerrainTypeToGunungsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('gunungs', function (Blueprint $table) {
            // TERRAIN TYPE: Menentukan jenis medan (Gunung, Bukit, Hutan, dll)
            // Logika: Memungkinkan sistem monitoring bersifat universal, tidak terbatas hanya pada gunung.
            $table->string('terrain_type')->default('mountain')->after('nama_gunung');
            
            // DIFFICULTY LEVEL: Tingkat kesulitan teknis medan
            $table->string('difficulty_level')->default('medium')->after('terrain_type');
        });
    }

    public function down()
    {
        Schema::table('gunungs', function (Blueprint $table) {
            $table->dropColumn(['terrain_type', 'difficulty_level']);
        });
    }
}
