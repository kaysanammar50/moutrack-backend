<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class TransformToSafetyFocus extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // 1. Drop achievements table
        Schema::dropIfExists('user_achievements');

        Schema::table('users', function (Blueprint $table) {
            $table->string('blood_type', 5)->nullable()->after('email');
            $table->text('allergies')->nullable()->after('blood_type');
            $table->text('medical_history')->nullable()->after('allergies');
            $table->string('emergency_contact_name')->nullable()->after('medical_history');
            $table->string('emergency_contact_phone')->nullable()->after('emergency_contact_name');
            $table->integer('weight')->nullable()->after('emergency_contact_phone');
            $table->integer('height')->nullable()->after('weight');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'blood_type', 'allergies', 'medical_history', 
                'emergency_contact_name', 'emergency_contact_phone', 
                'weight', 'height'
            ]);
        });
    }
}
