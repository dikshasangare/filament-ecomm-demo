<?php

namespace App\Filament\Widgets;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Filament\Support\Enums\IconPosition;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class TestStatsWidget extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $chartUserData = collect(range(29, 0))->map(function ($daysAgo) {
            return User::whereDate(
                'created_at',
                now()->subDays($daysAgo)
            )->count();
        })->toArray();

        $chartProductData = collect(range(29, 0))->map(function ($daysAgo) {
            return Product::whereDate(
                'created_at',
                now()->subDays($daysAgo)
            )->count();
        })->toArray();
        $chartCategoryData = collect(range(29, 0))->map(function ($daysAgo) {
            return Category::whereDate(
                'created_at',
                now()->subDays($daysAgo)
            )->count();
        })->toArray();
        return [
            Stat::make("Total User", User::count())
                ->description("In last 30 days")
                ->descriptionIcon(Heroicon::ArrowUpLeft, IconPosition::Before)
                ->chart($chartUserData)
                ->descriptionColor("info")
                ->color("info"),
            Stat::make("Total Product", Product::count())
                ->description("In last 30 days")
                ->descriptionIcon(Heroicon::ArrowUpLeft, IconPosition::Before)
                ->chart($chartProductData)
                ->descriptionColor("success")
                ->color("success"),
            Stat::make("Total Category", Category::count())
                ->description("In last 30 days")
                ->descriptionIcon(Heroicon::ArrowUpLeft, IconPosition::Before)
                ->chart($chartCategoryData)
                ->descriptionColor("primary")
                ->color("primary")
        ];
    }
}
