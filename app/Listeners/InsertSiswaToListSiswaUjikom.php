<?php

namespace App\Listeners;

use App\Events\SiswaMendaftarUjikom;
use App\Models\CounterNomorSertifPerInstansi;
use App\Models\ListSiswaUjikom;
use App\Models\UjiKompetensi;
use Illuminate\Support\Facades\DB;

class InsertSiswaToListSiswaUjikom
{
    public function handle(SiswaMendaftarUjikom $event): void
    {
        DB::transaction(function () use ($event) {
            $ujiKompetensi = UjiKompetensi::findOrFail($event->ujiKompetensiId);
            $nextNumber = CounterNomorSertifPerInstansi::reserveNextNumber($ujiKompetensi->instansi_id);
            $nomorSertifikat = ListSiswaUjikom::formatNomorSertifikat($nextNumber);

            ListSiswaUjikom::create([
                'user_id' => $event->userId,
                'uji_kompetensi_id' => $event->ujiKompetensiId,
                'nomor_sertifikat' => $nomorSertifikat,
            ]);
        });
    }
}
