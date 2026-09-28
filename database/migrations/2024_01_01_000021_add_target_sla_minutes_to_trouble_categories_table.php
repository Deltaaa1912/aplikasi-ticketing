<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('trouble_categories', function (Blueprint $table) {
            $table->unsignedInteger('target_sla_minutes')->default(120)->after('deskripsi');
        });
    }

    public function down(): void
    {
        Schema::table('trouble_categories', function (Blueprint $table) {
            $table->dropColumn('target_sla_minutes');
        });
    }
};
