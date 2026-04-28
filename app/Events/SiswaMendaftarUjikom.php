<?php

namespace App\Events;

use App\Models\ListSiswaUjikom;
use App\Models\UjiKompetensi;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SiswaMendaftarUjikom implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public int $userId;
    public int $ujiKompetensiId;
    public UjiKompetensi $ujiKompetensi;
    public function __construct(int $userId, int $ujiKompetensiId)
    {
        $this->userId = $userId;
        $this->ujiKompetensiId = $ujiKompetensiId;
        $this->ujiKompetensi = UjiKompetensi::find($ujiKompetensiId);
    }
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('admin-channel'),
        ];
    }
}
