<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trouble_categories', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nama');
            $table->text('deskripsi')->nullable();
            // FIX: dulunya string bebas -> disamakan dgn enum priority di tabel tickets
            $table->enum('default_priority', ['low', 'medium', 'high', 'urgent'])->nullable();
            $table->uuid('create_by')->nullable();
            $table->uuid('update_by')->nullable();
            $table->uuid('delete_by')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trouble_categories');
    }
};
