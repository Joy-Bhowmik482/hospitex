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
        if (!Schema::hasTable('reports') || Schema::hasColumn('reports', 'is_favorite')) {
            return;
        }

        Schema::table('reports', function (Blueprint $table) {
            $table->boolean('is_favorite')->default(false)->after('data');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('reports') || !Schema::hasColumn('reports', 'is_favorite')) {
            return;
        }

        Schema::table('reports', function (Blueprint $table) {
            $table->dropColumn('is_favorite');
        });
    }
};
