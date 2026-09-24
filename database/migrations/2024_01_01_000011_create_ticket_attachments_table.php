<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ticket_attachments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('ticket_id')->constrained('tickets')->cascadeOnDelete();
            $table->string('file_url');
            $table->string('file_type');
            $table->timestamp('uploaded_at')->useCurrent();
            $table->uuid('uploaded_by')->nullable(); // FIX: dulunya "uploaded_by" tipe number, disamakan uuid
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ticket_attachments');
    }
};
