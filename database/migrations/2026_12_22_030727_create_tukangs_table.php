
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
            $table->string('nama_tukang')->required();
            $table->string('email')->nullable()->unique();
            $table->string('password')->nullable();
            $table->foreignId('proyek_id')
                ->constrained('proyeks', 'id')
                ->cascadeOnDelete();
            $table->decimal('upah_harian', 12, 2)->default(0);
            $table->string('status')->default('aktif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tukangs');
    }
};
