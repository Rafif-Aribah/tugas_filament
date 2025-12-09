<?php

namespace App\Filament\Widgets;

use App\Models\Product;
use Filament\Widgets\ChartWidget;

class StatsOverview extends ChartWidget
{
    protected ?string $heading = 'Stock Overview';

    protected function getData(): array
    {
        $products = Product::all();
        $labels = $products->pluck('name');
        $data = $products->pluck('price');

        // generate warna otomatis biar tiap produk beda warna
        $colors = $products->map(function () {
            return '#' . substr(md5(uniqid()), 0, 6);
        });

        return [
            'labels' => $labels,
            'datasets' => [
                [
                    'label' => 'Stock Product',
                    'data' => $data,
                    'backgroundColor' => $colors,
                    'hoverOffset' => 4,
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'pie';
    }
}
