<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('photos', function (Blueprint $table) {
            // Add user_id if it doesn't exist
            if (!Schema::hasColumn('photos', 'user_id')) {
                $table->integer('user_id')->nullable()->after('id_photo');
                
                // Optional: Add foreign key if you want strict integrity
                // $table->foreign('user_id')->references('id_user')->on('users')->onDelete('cascade');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('photos', function (Blueprint $table) {
            if (Schema::hasColumn('photos', 'user_id')) {
                $table->dropColumn('user_id');
            }
        });
    }
};
