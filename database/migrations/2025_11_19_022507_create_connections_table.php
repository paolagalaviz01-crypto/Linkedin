<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('connections', function (Blueprint $table) {
            $table->id();

            // User who sends the invitation
            $table->unsignedBigInteger('requester_id');

            // User who receives the invitation
            $table->unsignedBigInteger('receiver_id');

            $table->enum('status', ['pending', 'accepted', 'rejected', 'cancelled'])->default('pending');

            $table->timestamps();

            // Foreign keys
            $table->foreign('requester_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('receiver_id')->references('id')->on('users')->onDelete('cascade');

            // Prevent duplicates of same connection
            $table->unique(['requester_id', 'receiver_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('connections');
    }
};
