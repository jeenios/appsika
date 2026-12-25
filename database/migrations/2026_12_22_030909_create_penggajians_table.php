<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penggajians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('periode_id')->constrained('periode_gajis')->cascadeOnDelete();
            $table->foreignId('admin_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedInteger('total_kehadiran')->default(0);
            $table->decimal('upah_harian', 12, 2)->default(0);
            $table->decimal('total_upah', 12, 2)->default(0);
            $table->decimal('total_lembur', 8, 2)->default(0);
            $table->decimal('upah_lembur', 12, 2)->default(0);
            $table->decimal('total_gaji', 12, 2)->default(0);
            $table->timestamps();

            $table->unique(['user_id', 'periode_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penggajians');
    }
};
