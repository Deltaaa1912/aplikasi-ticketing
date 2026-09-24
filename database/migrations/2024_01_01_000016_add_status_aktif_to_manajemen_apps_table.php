<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('manajemen_apps', function (Blueprint $table) {
            if (!Schema::hasColumn('manajemen_apps', 'status_aktif')) {
                $table->boolean('status_aktif')->default(true)->after('url');
            }
        });
    }

    public function down(): void
    {
        Schema::table('manajemen_apps', function (Blueprint $table) {
            if (Schema::hasColumn('manajemen_apps', 'status_aktif')) {
                $table->dropColumn('status_aktif');
            }
        });
    }
};
