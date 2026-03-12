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
            'week' => 'Last week',
            'month' => 'Last month',
            'year' => 'This year',
        ];
    }
    protected function getData(): array
    {
        $data = Trend::query(User::getPeserta())
            ->between(
                $this->filter === 'week' ? now()->subWeek() : ($this->filter === 'month' ? now()->subMonth() : now()->startOfYear()),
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
