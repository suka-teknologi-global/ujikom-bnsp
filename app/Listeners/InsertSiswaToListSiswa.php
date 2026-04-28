<?php

namespace App\Listeners;

use App\Events\SiswaMendaftarUjikom;
use App\Models\ListSiswaUjikom;

class InsertSiswaToListSiswa
{
    public function handle(SiswaMendaftarUjikom $event): void
    {
        ListSiswaUjikom::create([
            'user_id' => $event->userId,
            'uji_kompetensi_id' => $event->ujiKompetensiId,
        ]);
    }
}
