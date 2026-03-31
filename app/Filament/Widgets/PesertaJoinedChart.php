<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\User;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;

class PesertaJoinedChart extends ChartWidget
{
    protected ?string $heading = 'Chart Peserta Bergabung';
    protected static ?int $sort = 3;
    protected int | string | array $columnSpan = 'full';
    protected ?string $maxHeight = '500px';
    public ?string $filter = 'month';
    public static function canView(): bool
    {
        // Hanya admin dan super-admin yang dapat melihat widget ini
        return auth()->user()->hasRole(['admin', 'super_admin']);
    }
    protected function getFilters(): ?array
    {
        return [
            'month' => 'Bulan ini',
            'three_months' => '3 Bulan terakhir',
            'six_months' => '6 Bulan terakhir',
            'nine_months' => '9 Bulan terakhir',
            'year' => 'Tahun ini',
        ];
    }
    protected function getData(): array
    {
        $data = Trend::query(User::getPeserta())
            ->between(
                match ($this->filter) {
                    'month' => now()->subMonth(),
                    'three_months' => now()->subMonths(3),
                    'six_months' => now()->subMonths(6),
                    'nine_months' => now()->subMonths(9),
                    'year' => now()->startOfYear(),
                    default => now()->subMonth(),
                },
                now()
            )
            ->perMonth()
            ->count();

        return [
            'datasets' => [
                [
                    'label' => 'Peserta Mendaftar',
                    'data' => $data->map(fn(TrendValue $value) => $value->aggregate)->toArray(),
                    'backgroundColor' => '#3B82F6',
                ],
            ],
            'labels' => $data->map(fn(TrendValue $value) => $value->date)->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
