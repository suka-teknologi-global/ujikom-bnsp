<?php

use App\Models\ListAsesorUjikom;
use App\Models\UjiKompetensi;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('list_siswa_ujikoms', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_sertifikat')->nullable();
            $table->foreignIdFor(UjiKompetensi::class)->nullable()->constrained()->onDelete('set null');
            $table->foreignIdFor(User::class)->nullable()->constrained()->onDelete('set null');
            $table->foreignIdFor(ListAsesorUjikom::class, 'asesor_id')->nullable()->constrained('list_asesor_ujikoms')->onDelete('set null');
            $table->integer('pengetahuan')->nullable();
            $table->integer('skill')->nullable();
            $table->integer('sikap')->nullable();
            $table->integer('nilai')->nullable();
            $table->string('keterangan')->nullable();
            $table->string('link_sertifikat')->nullable();
            $table->unique('nomor_sertifikat');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('list_siswa_ujikoms');
    }
};
