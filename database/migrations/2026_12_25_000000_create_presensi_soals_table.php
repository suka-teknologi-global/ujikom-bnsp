<?php

use App\Models\UjiKompetensi;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('presensi_soals', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(UjiKompetensi::class)->constrained()->cascadeOnDelete();
            $table->text('pertanyaan');
            $table->json('opsi');
            $table->string('jawaban_benar', 1);
            $table->decimal('bobot_nilai', 8, 2)->default(1);
            $table->timestamps();

            $table->index(['uji_kompetensi_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('presensi_soals');
    }
};
