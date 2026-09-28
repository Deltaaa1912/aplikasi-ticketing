<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pics', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained('users');
            $table->foreignUuid('apps_id')->nullable()->constrained('manajemen_apps');
            $table->boolean('status_aktif')->default(true);
            $table->boolean('diaktifkan')->default(true);
            $table->uuid('created_by')->nullable();
            $table->uuid('update_by')->nullable();
            $table->uuid('delete_by')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pics');
    }
};
