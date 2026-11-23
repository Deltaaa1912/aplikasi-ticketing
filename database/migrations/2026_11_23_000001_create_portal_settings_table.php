<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portal_settings', function (Blueprint $table) {
            $table->id();
            $table->boolean('portal_enabled')->default(true);
            $table->boolean('work_hours_enabled')->default(true);
            $table->string('work_start_time', 5)->default('08:00');
            $table->string('work_end_time', 5)->default('17:00');
            $table->boolean('allow_weekend')->default(false);
            $table->text('closed_message')->nullable();
            $table->timestamps();
        });

        DB::table('portal_settings')->insert([
            'portal_enabled' => true,
            'work_hours_enabled' => true,
            'work_start_time' => '08:00',
            'work_end_time' => '17:00',
            'allow_weekend' => false,
            'closed_message' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('portal_settings');
    }
};
