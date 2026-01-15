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
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            //Clave Foranea a Users: user_id Unico(1:1)
            $table->foreignId('user_id')->unique()->constrained()->onDelete('cascade');
    
            $table->string('headline')->nullable(); //"Titular profesional"
            $table->text('about')->nullable(); //"Acerca de mí"
            $table->string('location')->nullable(); 
            $table->string('profile_picture')->nullable();
            $table->string('linkedin_url')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
