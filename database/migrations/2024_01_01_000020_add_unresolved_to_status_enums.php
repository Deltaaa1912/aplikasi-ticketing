<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE tickets MODIFY COLUMN status ENUM('open', 'pending', 'resolved', 'unresolved', 'escalated', 'closed', 'reopen') DEFAULT 'open'");
        DB::statement("ALTER TABLE ticket_status_histories MODIFY COLUMN old_status ENUM('open', 'pending', 'resolved', 'unresolved', 'escalated', 'closed', 'reopen') NULL");
        DB::statement("ALTER TABLE ticket_status_histories MODIFY COLUMN new_status ENUM('open', 'pending', 'resolved', 'unresolved', 'escalated', 'closed', 'reopen') NOT NULL");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE tickets MODIFY COLUMN status ENUM('open', 'pending', 'resolved', 'escalated', 'closed', 'reopen') DEFAULT 'open'");
        DB::statement("ALTER TABLE ticket_status_histories MODIFY COLUMN old_status ENUM('open', 'pending', 'resolved', 'unresolved', 'escalated', 'closed', 'reopen') NULL");
        DB::statement("ALTER TABLE ticket_status_histories MODIFY COLUMN new_status ENUM('open', 'pending', 'resolved', 'escalated', 'closed', 'reopen') NOT NULL");
    }
};
