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
            // Add new user information fields
            $table->string('lastname')->nullable()->after('name');
            $table->string('institution')->nullable()->after('lastname');
            $table->string('career')->nullable()->after('institution');
            $table->string('last_position')->nullable()->after('career');
            $table->string('work_institution')->nullable()->after('last_position');

            // Verification code fields
            $table->string('verification_code', 6)->nullable()->after('work_institution');
            $table->timestamp('code_expires_at')->nullable()->after('verification_code');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'lastname',
                'institution',
                'career',
                'last_position',
                'work_institution',
                'verification_code',
                'code_expires_at',
            ]);
        });
    }
};
