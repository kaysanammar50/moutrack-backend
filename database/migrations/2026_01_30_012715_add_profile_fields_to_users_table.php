<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddProfileFieldsToUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('gender', ['L', 'P'])->nullable()->after('email');
            $table->text('address')->nullable()->after('gender');
            $table->string('profile_photo_path', 2048)->nullable()->after('address');
            $table->string('phone_number')->nullable()->after('profile_photo_path');
            $table->string('emergency_contact')->nullable()->after('phone_number');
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
                'gender',
                'address',
                'profile_photo_path',
                'phone_number',
                'emergency_contact',
            ]);
        });
    }
}
