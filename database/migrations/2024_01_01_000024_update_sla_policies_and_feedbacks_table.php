<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sla_policies', function (Blueprint $table) {
            $table->unsignedInteger('resolution_time_minutes')->default(480)->after('response_time_minutes');
            $table->unique('priority');
        });

        Schema::table('feedbacks', function (Blueprint $table) {
            $table->unique('ticket_id');
        });
    }

    public function down(): void
    {
        Schema::table('sla_policies', function (Blueprint $table) {
            $table->dropUnique(['priority']);
            $table->dropColumn('resolution_time_minutes');
        });

        Schema::table('feedbacks', function (Blueprint $table) {
            $table->dropUnique(['ticket_id']);
        });
    }
};
