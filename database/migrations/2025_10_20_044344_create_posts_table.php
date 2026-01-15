<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /***
     * Run the migrations.
     
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            //Llave foranea a Users
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
    
            $table->text('content');
        $table->enum('type', ['Article', 'Job', 'Regular']); // Tipo de publicación
            $table->timestamps();
        });
    }
        */
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
