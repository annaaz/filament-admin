<?php

namespace App\Filament\Pages;

use App\Models\Link;
use App\Models\Post;
use App\Models\Product;
use Filament\Http\Response;
use Filament\Pages\Page;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Filament\Widgets\Widget;
use Illuminate\Support\Facades\Route;

class Dashboard extends Page
{
    protected static ?string $navigationIcon = 'heroicon-home';
    protected static string $view = 'filament.pages.dashboard';
    protected static ?string $title = 'Dashboard';
    protected static ?string $navigationLabel = 'Dashboard';
    protected static ?string $slug = ''; // Empty string makes it the root of the admin panel
    protected static ?string $navigationGroup = null; // This will make it appear at the top
    protected static ?int $navigationSort = -999; // Ensure it's always first

    protected function getHeaderWidgets(): array
    {
        return [
            AccountWidget::class,
            FilamentInfoWidget::class,
        ];
    }

    protected function getWidgets(): array
    {
        return [
            \App\Filament\Widgets\PostsProductsChart::class,
        ];
    }

    protected function getStats(): array
    {
        return [
            'posts' => [
                'count' => Post::count(),
                'label' => 'Total Posts',
                'icon' => 'heroicon-o-document-text',
                'color' => 'primary',
            ],
            'products' => [
                'count' => Product::count(),
                'label' => 'Total Products',
                'icon' => 'heroicon-o-shopping-bag',
                'color' => 'success',
            ],
            'links' => [
                'count' => Link::count(),
                'label' => 'Total Links',
                'icon' => 'heroicon-o-link',
                'color' => 'warning',
            ],
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return 'New';
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'success';
    }
}
