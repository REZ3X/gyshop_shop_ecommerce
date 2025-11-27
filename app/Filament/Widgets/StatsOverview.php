<?php

namespace App\Filament\Widgets;

use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Spatie\Permission\Models\Role;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $user = auth()->user();
        $stats = [];

        if ($user->can('view_any_user') || $user->hasRole('super_admin')) {
            $stats[] = Stat::make('Total Users', User::count())
                ->description('All registered users')
                ->descriptionIcon('heroicon-m-users')
                ->color('success');
        }

        if ($user->can('view_any_role') || $user->hasRole('super_admin')) {
            $stats[] = Stat::make('Total Roles', Role::count())
                ->description('System roles')
                ->descriptionIcon('heroicon-m-shield-check')
                ->color('warning');
        }

        if ($user->can('view_any_product') || $user->hasRole('super_admin')) {
            $stats[] = Stat::make('Total Products', Product::count())
                ->description('Available products')
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->color('info');
        }

        if ($user->can('view_any_category') || $user->hasRole('super_admin')) {
            $stats[] = Stat::make('Total Categories', Category::count())
                ->description('Product categories')
                ->descriptionIcon('heroicon-m-tag')
                ->color('primary');
        }

        return $stats;
    }
}