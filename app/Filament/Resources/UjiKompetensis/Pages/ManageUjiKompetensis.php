<?php

namespace App\Filament\Resources\UjiKompetensis\Pages;

use App\Filament\Resources\UjiKompetensis\UjiKompetensiResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageUjiKompetensis extends ManageRecords
{
    protected static string $resource = UjiKompetensiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->mutateDataUsing(function (array $data) {
                $data['kode_uji'] = $this->generateCodeUjikompetensi();
                return $data;
            }),
        ];
    }

    private function generateCodeUjikompetensi(): string
    {
        $latestUjiKompetensi = $this->getResource()::getModel()::latest()->first();
        $latestCode = $latestUjiKompetensi ? (int) str_replace('UK-', '', $latestUjiKompetensi->kode_uji) : 0;
        return 'UK-' . str_pad($latestCode + 1, 4, '0', STR_PAD_LEFT);
    }
}
