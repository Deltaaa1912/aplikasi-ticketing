<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('trouble_categories', function (Blueprint $table) {
            $table->string('default_priority')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('trouble_categories', function (Blueprint $table) {
            $table->string('default_priority')->nullable(false)->change();
        });
    }
};
