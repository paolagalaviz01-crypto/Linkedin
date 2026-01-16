<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->string('address')->nullable()->after('location');
            $table->string('birth_month')->nullable();
            $table->unsignedTinyInteger('birth_day')->nullable();
            $table->enum('birth_visibility', ['private', 'connections', 'public'])
                ->default('private');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            //
        });
    }
};
