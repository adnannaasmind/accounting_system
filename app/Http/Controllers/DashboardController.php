<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display optimized dashboard with orders, customers, and items
     * 
     * Optimization strategies:
     * 1. Eager loading relationships (with()) to prevent N+1 queries
     * 2. Pagination to limit data loaded
     * 3. Caching for frequently accessed data
     * 4. Indexed columns for faster queries
     * 5. Select only needed columns
     */
    public function index(Request $request)
    {
        $companyId = session('current_company_id') ?? Auth::user()->companies()->first()?->id;

        if (!$companyId) {
            return view('dashboard', [
                'orders' => collect(),
                'stats' => [],
            ]);
        }

        // Cache key based on company and page
        $page = $request->get('page', 1);
        $cacheKey = "dashboard_orders_company_{$companyId}_page_{$page}";
        
        // Cache stats for 5 minutes
        $statsCacheKey = "dashboard_stats_company_{$companyId}";
        
        // Get cached stats or calculate
        $stats = Cache::remember($statsCacheKey, 300, function () use ($companyId) {
            return $this->calculateStats($companyId);
        });

        // Get orders with eager loading and pagination
        // Using pagination instead of loading all 10,000 orders
        $perPage = 50; // Adjust based on needs
        
        $orders = Order::where('company_id', $companyId)
            // Eager load relationships to prevent N+1 queries
            ->with([
                'customer:id,company_id,name,email,phone',
                'items:id,order_id,item_name,quantity,unit_price,total_price'
            ])
            // Select only needed columns
            ->select([
                'id',
                'company_id',
                'customer_id',
                'order_number',
                'order_date',
                'total_amount',
                'status',
                'created_at'
            ])
            // Use indexed columns for ordering
            ->orderBy('order_date', 'desc')
            ->orderBy('id', 'desc')
            // Paginate to limit data loaded per page
            ->paginate($perPage)
            ->appends($request->query());

        // Optional: Cache the paginated results for 1 minute
        // Uncomment if the data doesn't change frequently
        // $orders = Cache::remember($cacheKey, 60, fn() => $orders);

        return view('dashboard', [
            'orders' => $orders,
            'stats' => $stats,
        ]);
    }

    /**
     * Calculate dashboard statistics with optimized queries
     */
    protected function calculateStats(int $companyId): array
    {
        // Use DB queries with aggregations instead of loading all records
        $totalOrders = DB::table('orders')
            ->where('company_id', $companyId)
            ->count();

        $totalRevenue = DB::table('orders')
            ->where('company_id', $companyId)
            ->where('status', 'completed')
            ->sum('total_amount');

        $totalCustomers = DB::table('customers')
            ->where('company_id', $companyId)
            ->distinct('id')
            ->count();

        $pendingOrders = DB::table('orders')
            ->where('company_id', $companyId)
            ->where('status', 'pending')
            ->count();

        return [
            'total_orders' => $totalOrders,
            'total_revenue' => $totalRevenue ?? 0,
            'total_customers' => $totalCustomers,
            'pending_orders' => $pendingOrders,
        ];
    }
}
