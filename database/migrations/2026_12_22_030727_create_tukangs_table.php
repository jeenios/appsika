
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tukangs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->unique()
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('proyek_id')
                ->constrained('proyeks')
                ->cascadeOnDelete();

            $table->decimal('upah_harian', 12, 2)->default(0);

            $table->enum('status', ['aktif', 'tidak_aktif'])
                ->default('aktif');

            $table->string('kode_qr')->unique();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tukangs');
    }
};
