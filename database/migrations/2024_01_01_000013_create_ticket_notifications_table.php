<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// FIX: nama tabel diganti dari "notifications" -> "ticket_notifications" supaya
// tidak bentrok dengan tabel default milik Laravel Notification (database notifications).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ticket_notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('ticket_id')->constrained('tickets')->cascadeOnDelete();
            $table->string('recipient');
            $table->enum('channel', ['mail', 'database', 'whatsapp'])->default('database'); // FIX: dibatasi enum
            $table->string('event_type'); // contoh: ticket_assigned, sla_breach, status_changed
            $table->timestamp('send_at')->nullable();
            $table->enum('status', ['pending', 'sent', 'failed'])->default('pending'); // FIX: dibatasi enum
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ticket_notifications');
    }
};
