<?php

use App\Models\UjiKompetensi;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('presensis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id')->nullable()->constrained()->nullOnDelete();
            $table->string('kode_presensi')->unique();
            $table->string('nama_presensi');
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });

        Schema::table('uji_kompetensis', function (Blueprint $table) {
            $table->foreignId('presensi_id')->nullable()->after('program_id')->constrained('presensis')->nullOnDelete();
        });

        Schema::table('presensi_soals', function (Blueprint $table) {
            $table->foreignId('presensi_id')->nullable()->after('id')->constrained('presensis')->cascadeOnDelete();
            $table->dropForeign(['uji_kompetensi_id']);
            $table->unsignedBigInteger('uji_kompetensi_id')->nullable()->change();
            $table->foreign('uji_kompetensi_id')->references('id')->on('uji_kompetensis')->cascadeOnDelete();
        });

        UjiKompetensi::query()->with('presensiSoals')->each(function (UjiKompetensi $ujiKompetensi): void {
            if ($ujiKompetensi->presensiSoals->isEmpty()) {
                return;
            }

            $code = 'MIG-' . str_pad((string) $ujiKompetensi->id, 6, '0', STR_PAD_LEFT);
            $presensiId = DB::table('presensis')->insertGetId([
                'program_id' => $ujiKompetensi->program_id,
                'kode_presensi' => $code,
                'nama_presensi' => 'Presensi ' . $ujiKompetensi->kode_uji,
                'deskripsi' => 'Bank soal hasil migrasi dari ' . $ujiKompetensi->kode_uji,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('presensi_soals')->where('uji_kompetensi_id', $ujiKompetensi->id)->update(['presensi_id' => $presensiId]);
            DB::table('uji_kompetensis')->where('id', $ujiKompetensi->id)->update(['presensi_id' => $presensiId]);
        });
    }

    public function down(): void
    {
        Schema::table('presensi_soals', function (Blueprint $table) {
            $table->dropForeign(['presensi_id']);
            $table->dropColumn('presensi_id');
        });

        Schema::table('uji_kompetensis', function (Blueprint $table) {
            $table->dropForeign(['presensi_id']);
            $table->dropColumn('presensi_id');
        });

        Schema::dropIfExists('presensis');
    }
};
