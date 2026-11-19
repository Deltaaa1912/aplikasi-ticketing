<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ticket_messages', function (Blueprint $table) {
            $table->timestamp('deleted_for_all_at')->nullable()->after('edited_at');
            $table->boolean('deleted_for_reporter')->default(false)->after('deleted_for_all_at');
            $table->json('deleted_for_staff_ids')->nullable()->after('deleted_for_reporter');
        });
    }

    public function down(): void
    {
        Schema::table('ticket_messages', function (Blueprint $table) {
            $table->dropColumn(['deleted_for_all_at', 'deleted_for_reporter', 'deleted_for_staff_ids']);
        });
    }
};
