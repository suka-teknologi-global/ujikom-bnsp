<?php

namespace App\Filament\Resources\PresensiAttempts\Pages;

use App\Filament\Resources\PresensiAttempts\PresensiAttemptResource;
use Filament\Resources\Pages\ManageRecords;

class ManagePresensiAttempts extends ManageRecords
{
    protected static string $resource = PresensiAttemptResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
