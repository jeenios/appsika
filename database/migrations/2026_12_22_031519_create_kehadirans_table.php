<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kehadirans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('tukang_id')
                ->constrained('tukangs')
                ->cascadeOnDelete();

            $table->foreignId('proyek_id')
                ->constrained('proyeks', 'id')
                ->cascadeOnDelete();

            $table->date('tanggal');
            $table->time('jam_absen');
            $table->time('jam_keluar')->nullable();

            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            $table->decimal('latitude_keluar', 10, 7)->nullable();
            $table->decimal('longitude_keluar', 10, 7)->nullable();

            $table->string('status_kehadiran');

            $table->timestamps();

            $table->unique(['tukang_id', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kehadirans');
    }
};
