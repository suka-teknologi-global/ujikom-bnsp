<?php

use App\Models\Instansi;
use App\Models\Program;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('uji_kompetensis', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Program::class)->nullable()->constrained()->onDelete('set null');
            $table->foreignIdFor(Instansi::class)->nullable()->constrained()->onDelete('set null');
            $table->string('link_post_test')->nullable();
            $table->string('link_jawaban_post_test')->nullable();
            $table->string('file_soal_uji')->nullable();
            $table->string('skema')->nullable();
            $table->string('skema_in_en')->nullable();
            $table->string('kode_uji')->unique();
            $table->string('file_berita_acara')->nullable();
            $table->string('file_laporan_ujikom')->nullable();
            $table->timestamp('waktu_uji')->nullable();
            $table->enum('status_uji', ['dibuka', 'berjalan', 'ditutup'])->default('dibuka');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('uji_kompetensis');
    }
};
