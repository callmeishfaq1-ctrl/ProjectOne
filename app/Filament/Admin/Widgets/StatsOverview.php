<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Number;

class StatsOverview extends BaseWidget
{
    protected static ?string $pollingInterval = '30s';
    
    protected function getStats(): array
    {
        // Safe queries - no payment_status filter
        $totalRevenue = Order::sum('total_amount');
        $pendingOrders = Order::where('status', 'pending')->count();
        $unreadMessages = ContactMessage::where('is_read', false)->count();
        $averageRating = Review::avg('rating') ?? 0;
        
        return [
            Stat::make('Total Revenue', '$' . Number::format($totalRevenue, 2))
                ->description('All orders')
                ->descriptionIcon('heroicon-o-currency-dollar')
                ->color('success')
                ->chart($this->getRevenueChartData()),
                
            Stat::make('Total Products', Product::count())
                ->description(Product::where('is_active', true)->count() . ' active')
                ->descriptionIcon('heroicon-o-shopping-bag')
                ->color('primary')
                ->url(route('filament.admin.resources.products.index')),
                
            Stat::make('Total Orders', Order::count())
                ->description($pendingOrders . ' pending')
                ->descriptionIcon('heroicon-o-shopping-cart')
                ->color('warning')
                ->url(route('filament.admin.resources.orders.index')),
                
            Stat::make('Total Customers', User::where('role', 'customer')->count())
                ->description(User::where('role', 'admin')->count() . ' admins')
                ->descriptionIcon('heroicon-o-users')
                ->color('info')
                ->url(route('filament.admin.resources.users.index')),
                
            Stat::make('Categories', Category::count())
                ->description(Category::where('is_active', true)->count() . ' active')
                ->descriptionIcon('heroicon-o-tag')
                ->color('success'),
                
            Stat::make('Product Reviews', Review::count())
                ->description(Number::format($averageRating, 1) . ' avg rating')
                ->descriptionIcon('heroicon-o-star')
                ->color('warning'),
                
            Stat::make('Contact Messages', ContactMessage::count())
                ->description($unreadMessages . ' unread')
                ->descriptionIcon('heroicon-o-envelope')
                ->color('danger')
                ->url(route('filament.admin.resources.contact-messages.index')),
        ];
    }
    
    private function getRevenueChartData(): array
    {
        $revenueData = [];
        
        // Get revenue for last 7 days (without payment_status filter)
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $revenue = Order::whereDate('created_at', $date)
                ->sum('total_amount');
            $revenueData[] = $revenue;
        }
        
        return $revenueData;
    }
}