<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Client;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_products' => Product::count(),
            'active_products' => Product::where('is_active', true)->count(),
            'low_stock_count' => Product::whereColumn('quantity', '<=', 'alert_threshold')->count(),
            'total_clients' => Client::count(),
            'active_clients' => Client::where('is_active', true)->count(),
            'total_categories' => Category::count(),
            'stock_value' => Product::sum(DB::raw('price * quantity')),
            'total_movements_today' => StockMovement::whereDate('created_at', today())->count(),
        ];

        $lowStockProducts = Product::whereColumn('quantity', '<=', 'alert_threshold')
            ->with('category')
            ->limit(5)
            ->get();

        $recentMovements = StockMovement::with(['product', 'user'])
            ->latest()
            ->limit(5)
            ->get();

        return Inertia::render('Admin/Dashboard', [
            'stats' => $stats,
            'lowStockProducts' => $lowStockProducts,
            'recentMovements' => $recentMovements,
        ]);
    }
}
