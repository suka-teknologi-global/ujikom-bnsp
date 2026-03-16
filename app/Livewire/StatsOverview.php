<?php

namespace App\Livewire;

use Filament\Support\Enums\IconPosition;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{

    protected static ?int $sort = 2;
    protected int | string | array $columnSpan = 'full';

    protected function getStats(): array
    {
        return [
            Stat::make('Total Instansi', $this->getInstansiCount())
                ->description('Jumlah instansi yang terdaftar')
                ->hidden(!auth()->user()->hasRole(['admin', 'super_admin']))
                ->descriptionIcon('heroicon-s-building-office-2', IconPosition::Before)
                ->columnSpanFull()
                ->color('primary'),
            Stat::make(
                'Total Program',
                
                $this->getProgramCount()
            )
                ->description('Jumlah program yang tersedia')
                ->descriptionIcon('heroicon-s-beaker', IconPosition::Before)
                ->columnSpanFull()
                ->color('success'),
            Stat::make('Total Uji Kompetensi', $this->getUjiKompetensiCount())
                ->description('Jumlah uji kompetensi yang tersedia')
                ->descriptionIcon('heroicon-s-clipboard-document-list', IconPosition::Before)
                ->columnSpanFull()
                ->color('warning'),
        ];
    }

    private function getInstansiCount(): int
    {
        return \App\Models\Instansi::count();
    }

    private function getProgramCount(): int
    {
        return \App\Models\Program::count();
    }

    private function getUjiKompetensiCount(): int
    {
        return \App\Models\UjiKompetensi::count();
    }
}
