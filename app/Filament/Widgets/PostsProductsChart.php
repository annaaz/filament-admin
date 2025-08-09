<?php

namespace App\Filament\Widgets;

use App\Models\Post;
use App\Models\Product;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;

class PostsProductsChart extends ChartWidget
{
    protected static ?string $heading = 'Content Growth Overview';
    protected static ?string $description = 'Monthly trend of posts and products';
    protected static ?int $sort = 2;
    protected int | string | array $columnSpan = 'full';
    
    protected static ?string $maxHeight = '400px';
    
    protected function getFilters(): ?array
    {
        return [
            'this_year' => 'This Year',
            'last_year' => 'Last Year',
            'all_time' => 'All Time',
        ];
    }

    protected function getData(): array
    {
        $filter = $this->filter;
        
        // Set date range based on filter
        if ($filter === 'last_year') {
            $startDate = now()->subYear()->startOfYear();
            $endDate = now()->subYear()->endOfYear();
        } elseif ($filter === 'all_time') {
            $startDate = Post::min('created_at') ?? now()->startOfYear();
            $endDate = now()->endOfYear();
        } else { // this_year (default)
            $startDate = now()->startOfYear();
            $endDate = now()->endOfYear();
        }
        
        // Get monthly posts data
        $postsData = Trend::model(Post::class)
            ->between(
                start: $startDate,
                end: $endDate,
            )
            ->perMonth()
            ->count();

        // Get monthly products data
        $productsData = Trend::model(Product::class)
            ->between(
                start: $startDate,
                end: $endDate,
            )
            ->perMonth()
            ->count();

        // Generate labels based on date range
        $labels = [];
        $current = Carbon::parse($startDate)->startOfMonth();
        $end = Carbon::parse($endDate);
        
        while ($current->lte($end)) {
            $labels[] = $current->format('M Y');
            $current->addMonth();
        }

        return [
            'datasets' => [
                [
                    'label' => 'Posts',
                    'data' => $postsData->map(fn (TrendValue $value) => $value->aggregate),
                    'backgroundColor' => 'rgba(99, 102, 241, 0.2)',
                    'borderColor' => 'rgb(99, 102, 241)',
                    'borderWidth' => 2,
                    'tension' => 0.4,
                    'fill' => true,
                    'pointBackgroundColor' => 'rgb(99, 102, 241)',
                    'pointBorderColor' => '#fff',
                    'pointHoverBackgroundColor' => '#fff',
                    'pointHoverBorderColor' => 'rgb(99, 102, 241)',
                ],
                [
                    'label' => 'Products',
                    'data' => $productsData->map(fn (TrendValue $value) => $value->aggregate),
                    'backgroundColor' => 'rgba(16, 185, 129, 0.2)',
                    'borderColor' => 'rgb(16, 185, 129)',
                    'borderWidth' => 2,
                    'tension' => 0.4,
                    'fill' => true,
                    'pointBackgroundColor' => 'rgb(16, 185, 129)',
                    'pointBorderColor' => '#fff',
                    'pointHoverBackgroundColor' => '#fff',
                    'pointHoverBorderColor' => 'rgb(16, 185, 129)',
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    public static function canView(): bool
    {
        return true;
    }
}
