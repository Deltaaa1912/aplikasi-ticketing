<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ticket_status_histories', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('ticket_id')->constrained('tickets')->cascadeOnDelete();
            // FIX: old_status & new_status disamakan dgn enum status tiket
            $table->enum('old_status', ['open', 'pending', 'resolved', 'unresolved', 'escalated', 'closed', 'reopen'])->nullable();
            $table->enum('new_status', ['open', 'pending', 'resolved', 'unresolved', 'escalated', 'closed', 'reopen']);
            $table->foreignUuid('changed_by')->constrained('users');
            $table->string('note')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ticket_status_histories');
    }
};
