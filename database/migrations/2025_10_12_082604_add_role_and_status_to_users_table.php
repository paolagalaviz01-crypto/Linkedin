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
        Schema::table('users', function (Blueprint $table) {
            //Columna de rol, para diferenciar miembro, empresa, admin
            $table->enum('role', ['member', 'company','admin'])
                  ->default('member')
                  ->after('pasword');

            //Columna status, restaurar/suspender/bloquear
             $table->enum('status', ['active', 'suspended','blocked'])
                  ->default('active')
                  ->after('role');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
            $table->dropColumn('role');
            $table->dropColumn('status');
        });
    }
};
