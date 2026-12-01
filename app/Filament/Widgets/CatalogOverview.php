<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\CommunityPosts\CommunityPostResource;
use App\Filament\Resources\Products\ProductResource;
use App\Models\CommunityPost;
use App\Models\Product;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class CatalogOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 2;

    protected function getStats(): array
    {
        return [
            Stat::make('Total produk', Product::query()->count())
                ->icon('heroicon-o-shopping-bag')
                ->color('primary')
                ->url(ProductResource::getUrl('index')),
            Stat::make('Published', Product::query()->published()->count())
                ->icon('heroicon-o-eye')
                ->color('success')
                ->url(ProductResource::getUrl('index')),
            Stat::make('Sold Out', Product::query()->where('stock_quantity', '<=', 0)->where('is_preorder', false)->count())
                ->icon('heroicon-o-exclamation-triangle')
                ->color('danger')
                ->url(ProductResource::getUrl('index')),
            Stat::make('Unggulan', Product::query()->where('is_featured', true)->count())
                ->icon('heroicon-o-star')
                ->color('warning')
                ->url(ProductResource::getUrl('index')),
            Stat::make('Moderasi', CommunityPost::query()->where('status', 'pending')->count())
                ->icon('heroicon-o-photo')
                ->color('warning')
                ->url(CommunityPostResource::getUrl('index')),
        ];
    }
}
