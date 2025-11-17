<?php

namespace App\Filament\Widgets;

use App\Models\ArticleNews; 
use App\Models\Author;
use App\Models\Category;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Artikel', ArticleNews::count())
                ->description('Jumlah semua artikel berita')
                ->icon('heroicon-o-document-text'),
            
            Stat::make('Total Author', Author::count())
                ->description('Jumlah penulis terdaftar')
                ->icon('heroicon-o-users'),
                
            Stat::make('Total Kategori', Category::count())
                ->description('Jumlah kategori olahraga')
                ->icon('heroicon-o-tag'),
        ];
    }
}