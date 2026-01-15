<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('followers', function (Blueprint $table) {
            $table->id();

            // The follower (you)
            $table->unsignedBigInteger('user_id');

            // The user being followed
            $table->unsignedBigInteger('follower_id');

            $table->timestamps();

            // Foreign keys
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('follower_id')->references('id')->on('users')->onDelete('cascade');

            // Avoid duplicate follows
            $table->unique(['user_id', 'follower_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('followers');
    }
};
