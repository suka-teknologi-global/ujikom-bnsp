<?php

use App\Models\PresensiSoal;
use App\Models\UjiKompetensi;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('presensi_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(User::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(UjiKompetensi::class)->constrained()->cascadeOnDelete();
            $table->string('status')->default('sedang_dikerjakan');
            $table->decimal('nilai', 8, 2)->nullable();
            $table->decimal('total_bobot', 8, 2)->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();
            $table->unique(['user_id', 'uji_kompetensi_id']);
        });

        Schema::create('presensi_jawabans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('presensi_attempt_id')->constrained('presensi_attempts')->cascadeOnDelete();
            $table->foreignIdFor(PresensiSoal::class)->nullable()->constrained()->nullOnDelete();
            $table->text('pertanyaan_snapshot');
            $table->json('opsi_snapshot');
            $table->string('jawaban_peserta', 1);
            $table->string('jawaban_benar', 1);
            $table->decimal('bobot_nilai', 8, 2);
            $table->boolean('benar');
            $table->decimal('nilai', 8, 2)->default(0);
            $table->timestamps();
            $table->unique(['presensi_attempt_id', 'presensi_soal_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('presensi_jawabans');
        Schema::dropIfExists('presensi_attempts');
    }
};
