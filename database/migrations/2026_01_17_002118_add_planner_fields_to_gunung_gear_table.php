<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPlannerFieldsToGunungGearTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('gunung_gear', function (Blueprint $table) {
            $table->enum('trip_type', ['tektok', 'camp', 'both'])->default('both')->after('gear_id');
            $table->integer('min_quantity')->default(1)->after('trip_type');
            $table->string('unit')->default('pcs')->after('min_quantity');
            $table->boolean('is_per_day')->default(false)->after('unit');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('gunung_gear', function (Blueprint $table) {
            $table->dropColumn(['trip_type', 'min_quantity', 'unit', 'is_per_day']);
        });
    }
}
