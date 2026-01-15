<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            if (Schema::hasColumn('posts', 'type')) {
                $table->dropColumn('type');
            }

            $table->enum('visibility', ['public', 'connections', 'private'])
                  ->default('public')
                  ->after('content');
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn('visibility');

            $table->string('type')->nullable();
        });
    }
};
