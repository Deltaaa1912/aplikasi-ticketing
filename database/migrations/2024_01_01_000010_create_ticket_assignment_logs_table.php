<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ticket_assignment_logs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('ticket_id')->constrained('tickets')->cascadeOnDelete();
            $table->foreignUuid('assigned_to')->constrained('pics'); // PIC yg ditugaskan
            // FIX: "method" bertipe string bebas -> enum sesuai Use Case Diagram (Manual / Otomatis)
            $table->enum('method', ['manual', 'otomatis']);
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ticket_assignment_logs');
    }
};
