<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('ticket_number')->unique();
            $table->foreignUuid('user_id')->constrained('users'); // user pelapor
            $table->foreignUuid('pic_id')->nullable()->constrained('pics');
            $table->foreignUuid('trouble_category_id')->constrained('trouble_categories');
            $table->foreignUuid('apps_id')->constrained('manajemen_apps');
            $table->foreignUuid('feature_id')->nullable()->constrained('features');
            $table->foreignUuid('sla_policy_id')->nullable()->constrained('sla_policies');

            $table->enum('priority', ['low', 'medium', 'high', 'urgent'])->default('medium');
            $table->text('description');

            // FIX UTAMA: status di ERD lama bertipe "string" bebas.
            // Disamakan persis dengan Activity Diagram: Open -> Pending/Resolved -> Escalated -> Closed/Reopen
            $table->enum('status', [
                'open', 'pending', 'resolved', 'unresolved', 'escalated', 'closed', 'reopen',
            ])->default('open');

            $table->timestamp('waktu_awal')->nullable();   // saat tiket mulai ditangani (SLA start)
            $table->timestamp('waktu_selesai')->nullable(); // saat resolved

            $table->foreignUuid('verified_by')->nullable()->constrained('users'); // Supervisi
            $table->timestamp('verified_date')->nullable();
            $table->string('note_verified')->nullable();
            $table->timestamp('closed_at')->nullable();

            $table->uuid('created_by')->nullable();
            $table->uuid('update_by')->nullable();
            $table->uuid('deleted_by')->nullable();
            $table->softDeletes('deleted_at');
            $table->timestamps();

            $table->index(['status', 'priority']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
