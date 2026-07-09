<?php

namespace App\Repositories;

use App\Models\Product;
use App\Models\ProductInquiry;
use App\Repositories\Interfaces\DashboardRepositoryInterface;

class DashboardRepository implements DashboardRepositoryInterface
{
    public function getStatistics()
    {
        return [
            'total_products' => Product::count(),

            'new_inquiries' => ProductInquiry::where(
                'status',
                'pending'
            )->count(),

            'total_inquiries' => ProductInquiry::count(),

            'total_views' => Product::sum('view_count'),

            'recent_inquiries' => ProductInquiry::with('product')
                ->latest()
                ->take(5)
                ->get(),

            'top_products' => Product::withCount('inquiries')
                ->orderByDesc('view_count')
                ->take(5)
                ->get(),
        ];
    }
}