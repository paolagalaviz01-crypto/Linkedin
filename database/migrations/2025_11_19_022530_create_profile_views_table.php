<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profile_views', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('viewer_id'); // Who viewed
            $table->unsignedBigInteger('viewed_id'); // Profile viewed

            $table->timestamps();

            $table->foreign('viewer_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('viewed_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profile_views');
    }
};
