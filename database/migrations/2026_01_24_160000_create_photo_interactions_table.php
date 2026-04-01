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
        // 1. Photo Likes Table
        if (!Schema::hasTable('photo_likes')) {
            Schema::create('photo_likes', function (Blueprint $table) {
                $table->id();
                $table->bigInteger('photo_id');
                $table->integer('user_id'); // Match id_user in users table
                $table->timestamps();

                $table->foreign('photo_id')->references('id_photo')->on('photos')->onDelete('cascade');
                // Cross-database/table FK can be tricky if types differ, but logically:
                // $table->foreign('user_id')->references('id_user')->on('users')->onDelete('cascade');
                
                $table->unique(['photo_id', 'user_id']); // One like per user per photo
            });
        }

        // 2. Photo Comments Table
        if (!Schema::hasTable('photo_comments')) {
            Schema::create('photo_comments', function (Blueprint $table) {
                $table->id();
                $table->bigInteger('photo_id');
                $table->integer('user_id'); 
                $table->text('comment');
                $table->timestamps();

                $table->foreign('photo_id')->references('id_photo')->on('photos')->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('photo_comments');
        Schema::dropIfExists('photo_likes');
    }
};
