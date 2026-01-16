<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistics
        $totalProducts = Product::count();
        $totalOrders = Order::count();
        $totalRevenue = Order::where('status', '!=', 'cancelled')->sum('total');
        $totalCustomers = Customer::count();
        
        // Low stock products
        $lowStockProducts = Product::whereColumn('stock', '<=', 'min_stock')
            ->with('category')
            ->take(5)
            ->get();
            
        // Recent orders
        $recentOrders = Order::with('items')
            ->latest()
            ->take(5)
            ->get();
            
        // Sales chart data (last 7 days)
        $salesData = Order::where('status', '!=', 'cancelled')
            ->where('created_at', '>=', now()->subDays(7))
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(total) as total'))
            ->groupBy('date')
            ->orderBy('date')
            ->get();
            
        // Order status distribution
        $orderStats = Order::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get()
            ->pluck('count', 'status');
            
        return view('admin.dashboard', compact(
            'totalProducts',
            'totalOrders', 
            'totalRevenue',
            'totalCustomers',
            'lowStockProducts',
            'recentOrders',
            'salesData',
            'orderStats'
        ));
    }
}
