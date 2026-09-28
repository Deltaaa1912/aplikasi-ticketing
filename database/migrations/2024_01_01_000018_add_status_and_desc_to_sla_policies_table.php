<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sla_policies', function (Blueprint $table) {
            if (!Schema::hasColumn('sla_policies', 'status_aktif')) {
                $table->boolean('status_aktif')->default(true)->after('response_time_minutes');
            }
            if (!Schema::hasColumn('sla_policies', 'description')) {
                $table->string('description')->nullable()->after('status_aktif');
            }
        });
    }

    public function down(): void
    {
        Schema::table('sla_policies', function (Blueprint $table) {
            if (Schema::hasColumn('sla_policies', 'status_aktif')) {
                $table->dropColumn('status_aktif');
            }
            if (Schema::hasColumn('sla_policies', 'description')) {
                $table->dropColumn('description');
            }
        });
    }
};
