<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\Category;
use App\Models\ActivityLog;
use App\Models\User;
use App\Models\PurchaseOrder;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user && $user->role === 'admin') {
            return $this->adminDashboard(request());
        }

        return $this->staffDashboardView();
    }

    /**
     * API Index - Returns dashboard data as JSON
     */
    public function apiIndex(Request $request)
    {
        $user = auth()->user();

        try {
            if ($user && $user->role === 'admin') {
                return response()->json($this->getAdminDashboardData($request));
            }

            return response()->json($this->getStaffDashboardData($request));
        } catch (\Throwable $e) {
            Log::error('DashboardController apiIndex: '.$e->getMessage(), ['exception' => $e]);
            return response()->json([
                'error' => 'Unable to load dashboard data. database connection or query failed.',
                'stats' => [],
                'dailySalesReport' => [],
                'stockByCategory' => [],
                'salesRangeTotalRevenue' => 0,
                'salesRangeTotalItems' => 0,
                'totalStock' => 0
            ], 500);
        }
    }

    /**
     * Admin Dashboard for API
     */
    public function adminDashboard(Request $request = null)
    {
        $request = $request ?? request();

        try {
            return response()->json($this->getAdminDashboardData($request));
        } catch (\Throwable $e) {
            Log::error('DashboardController adminDashboard: '.$e->getMessage(), ['exception' => $e]);
            return response()->json([
                'error' => 'Unable to load admin dashboard. database connection or query failed.',
                'stats' => [],
                'dailySalesReport' => [],
                'stockByCategory' => [],
                'salesRangeTotalRevenue' => 0,
                'salesRangeTotalItems' => 0,
                'totalStock' => 0
            ], 500);
        }
    }

    /**
     * Get Admin Dashboard Data
     */
    private function getAdminDashboardData(Request $request)
    {
        $startDate = $request->get('start_date', now()->subDays(30)->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));

        try {
            $startDate = Carbon::parse($startDate)->startOfDay();
            $endDate = Carbon::parse($endDate)->endOfDay();
        } catch (\Exception $e) {
            $startDate = now()->subDays(30)->startOfDay();
            $endDate = now()->endOfDay();
        }

        // Calculate metrics
        $totalProducts = Product::count();
        $activeUsers = User::count();
        $totalRevenue = Sale::selectRaw('SUM(quantity * sale_price) as revenue')->value('revenue') ?? 0;
        $totalCategories = Category::count();
        $itemsSold = Sale::sum('quantity') ?? 0;
        $lowStockCount = Product::where('stock', '>', 0)
            ->whereColumn('stock', '<=', 'min_stock')
            ->count();

        $totalStock = Product::sum('stock') ?? 0;
        $purchaseOrders = PurchaseOrder::where('status', 'pending')->count();

        $newProducts = Product::where('created_at', '>=', now()->subDays(7))->count();

        $currentPeriodStart = now()->subDays(30)->startOfDay();
        $currentPeriodEnd = now()->endOfDay();
        $previousPeriodStart = now()->subDays(60)->startOfDay();
        $previousPeriodEnd = now()->subDays(31)->endOfDay();

        $currentRevenue = Sale::whereBetween('created_at', [$currentPeriodStart, $currentPeriodEnd])
            ->selectRaw('SUM(quantity * sale_price) as revenue')
            ->value('revenue') ?? 0;

        $previousRevenue = Sale::whereBetween('created_at', [$previousPeriodStart, $previousPeriodEnd])
            ->selectRaw('SUM(quantity * sale_price) as revenue')
            ->value('revenue') ?? 0;

        $salesGrowth = $previousRevenue > 0
            ? round((($currentRevenue - $previousRevenue) / abs($previousRevenue)) * 100, 1)
            : ($currentRevenue > 0 ? 100 : 0);

        $lowStockDelta = Product::where('stock', '>', 0)
            ->whereColumn('stock', '<=', 'min_stock')
            ->where('updated_at', '>=', now()->subDay())
            ->count();

        // Average calculations
        $avgProductPrice = Product::avg('unit_cost') ?? 0;
        $totalInventoryValue = Product::selectRaw('SUM(unit_cost * stock) as value')->first()->value ?? 0;
        $avgDailySales = Sale::selectRaw('SUM(quantity * sale_price) / NULLIF(COUNT(DISTINCT DATE(created_at)), 0) as avg')
            ->first()->avg ?? 0;
        $staffCount = User::where('role', 'staff')->count();

        // Low stock products
        $lowStockProducts = Product::whereColumn('stock', '<=', 'min_stock')
            ->with('category')
            ->orderBy('stock')
            ->get();

        // Recent sales
        $recentSales = Sale::with(['product.category'])
            ->latest('created_at')
            ->limit(5)
            ->get()
            ->map(function ($sale) {
                return [
                    'id' => $sale->id,
                    'product' => [
                        'id' => $sale->product?->id,
                        'name' => $sale->product?->name,
                        'stock' => $sale->product?->stock,
                        'min_stock' => $sale->product?->min_stock,
                        'category' => [
                            'id' => $sale->product?->category?->id,
                            'name' => $sale->product?->category?->name,
                        ],
                    ],
                    'quantity' => $sale->quantity ?? $sale->quantity_sold,
                    'revenue' => $sale->revenue,
                    'sold_at' => $sale->sold_at,
                ];
            });

        // Recent activity
        $recentActivity = ActivityLog::with('user')
            ->latest('created_at')
            ->limit(8)
            ->get();

        // Date filtered report
        $salesRangeQuery = Sale::whereBetween('created_at', [$startDate, $endDate]);

        $salesRangeTotalRevenue = $salesRangeQuery->selectRaw('SUM(quantity * sale_price) as revenue')->value('revenue') ?? 0;
        $salesRangeTotalItems = $salesRangeQuery->sum('quantity') ?? 0;

        $dailySalesReport = Sale::selectRaw('DATE(created_at) as date, SUM(quantity * sale_price) as revenue, SUM(quantity) as quantity')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $stockByCategory = Category::leftJoin('products', 'categories.id', '=', 'products.category_id')
            ->selectRaw(
                'categories.name as category, '
                . 'COALESCE(SUM(products.stock), 0) as total_stock, '
                . 'COALESCE(SUM(CASE WHEN products.stock > 0 AND products.stock <= products.min_stock THEN products.stock ELSE 0 END), 0) as low_stock, '
                . 'COALESCE(SUM(CASE WHEN products.stock > products.min_stock THEN products.stock ELSE 0 END), 0) as in_stock'
            )
            ->groupBy('categories.name')
            ->orderByDesc('total_stock')
            ->get();

        // Inventory status data for chart
        $totalProductCount = Product::count();
        $lowStockCountChart = Product::where('stock', '>', 0)
            ->whereColumn('stock', '<=', 'min_stock')
            ->count();
        $outOfStockCount = Product::where('stock', 0)->count();
        $inStockCount = $totalProductCount - $lowStockCountChart - $outOfStockCount;

        // Daily items sold data (fix undefined variable bug)
        $dailyItemsSold = Sale::selectRaw('DATE(created_at) as date, SUM(quantity) as quantity')
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Chart data
        $last30Days = Sale::selectRaw('DATE(created_at) as date, SUM(quantity * sale_price) as revenue')
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $chartData = [
            'salesLabels' => $last30Days->pluck('date')->toArray(),
            'salesData' => $last30Days->pluck('revenue')->toArray(),
            'inventoryLabels' => Category::pluck('name')->toArray(),
            'inventoryData' => Category::withCount('products')->pluck('products_count')->toArray()
        ];

        // Stat boxes
        $stats = [
            [
                'label' => 'Current Inventory Value',
                'value' => $totalInventoryValue,
                'color' => '#27ae60'
            ],
            [
                'label' => 'No. of Product Types',
                'value' => $totalProducts,
                'color' => '#34495e'
            ],
            [
                'label' => 'Average Item Cost',
                'value' => $avgProductPrice ?? 0,
                'color' => '#e67e22'
            ],
            [
                'label' => 'All Time Items Sold',
                'value' => $itemsSold ?? 0,
                'color' => '#2980b9'
            ],
            [
                'label' => 'All Time Sales',
                'value' => $totalRevenue ?? 0,
                'color' => '#27ae60'
            ]
        ];

        return [
            'stats' => $stats,
            'totalProducts' => $totalProducts,
            'activeUsers' => $activeUsers,
            'totalRevenue' => $totalRevenue,
            'totalCategories' => $totalCategories,
            'itemsSold' => $itemsSold,
            'lowStockCount' => $lowStockCount,
            'totalStock' => $totalStock,
            'purchaseOrders' => $purchaseOrders,
            'avgProductPrice' => $avgProductPrice,
            'totalInventoryValue' => $totalInventoryValue,
            'avgDailySales' => $avgDailySales,
            'staffCount' => $staffCount,
            'lowStockProducts' => $lowStockProducts,
            'recentSales' => $recentSales,
            'recentActivity' => $recentActivity,
            'salesRangeTotalRevenue' => $salesRangeTotalRevenue,
            'salesRangeTotalItems' => $salesRangeTotalItems,
            'dailySalesReport' => $dailySalesReport,
            'stockByCategory' => $stockByCategory,
            'chartData' => $chartData,
            'dailyItemsSold' => $dailyItemsSold,
            'inventoryStatus' => [
                'inStock' => $inStockCount,
                'lowStock' => $lowStockCountChart,
                'outOfStock' => $outOfStockCount
            ],
            'newProducts' => $newProducts,
            'salesGrowth' => $salesGrowth,
            'lowStockDelta' => $lowStockDelta
        ];
    }

    /**
     * Get Staff Dashboard Data
     */
    private function getStaffDashboardData(Request $request = null)
    {
        // This will be called for both view and API responses
        return $this->staffDashboardView();
    }

    /**
     * Staff Dashboard View
     */
    private function staffDashboardView()
    {
        $user = auth()->user();
        $userId = $user?->id;

        $todayStart = now()->startOfDay();
        $todayEnd = now()->endOfDay();
        $monthStart = now()->startOfMonth();
        $monthEnd = now()->endOfMonth();

        // Staff-specific sales metrics
        $monthlySalesCount = Sale::where('user_id', $userId)
            ->whereBetween('created_at', [$monthStart, $monthEnd])
            ->count();

        $todaySalesCount = Sale::where('user_id', $userId)
            ->whereBetween('created_at', [$todayStart, $todayEnd])
            ->count();

        $todayRevenue = Sale::where('user_id', $userId)
            ->whereBetween('created_at', [$todayStart, $todayEnd])
            ->selectRaw('SUM(quantity * sale_price) as revenue')
            ->value('revenue') ?? 0;

        $todayItemsSold = Sale::where('user_id', $userId)
            ->whereBetween('created_at', [$todayStart, $todayEnd])
            ->sum('quantity') ?? 0;

        $averageSale = Sale::where('user_id', $userId)
            ->selectRaw('AVG(quantity * sale_price) as avg')
            ->value('avg') ?? 0;

        $totalRevenue = Sale::where('user_id', $userId)
            ->selectRaw('SUM(quantity * sale_price) as revenue')
            ->value('revenue') ?? 0;

        $totalProducts = Product::count();
        $totalStock = Product::sum('stock');
        $inventoryValue = Product::selectRaw('SUM(unit_cost * stock) as value')->first()->value ?? 0;
        $avgPrice = Product::avg('unit_cost');

        // Last 30 days sales chart data (staff-specific)
        $last30Days = Sale::where('user_id', $userId)
            ->selectRaw('DATE(created_at) as date, SUM(quantity * sale_price) as revenue')
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Last 30 days items sold data (staff-specific)
        $dailyItemsSold = Sale::where('user_id', $userId)
            ->selectRaw('DATE(created_at) as date, SUM(quantity) as quantity')
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Inventory status data for chart
        $totalProductCount = Product::count();
        $lowStockCount = Product::where('stock', '>', 0)
            ->whereColumn('stock', '<=', 'min_stock')
            ->count();
        $outOfStockCount = Product::where('stock', 0)->count();
        $inStockCount = $totalProductCount - $lowStockCount - $outOfStockCount;

        // Low stock products
        $lowStockProducts = Product::whereColumn('stock', '<=', 'min_stock')
            ->with('category')
            ->limit(5)
            ->get();

        // Recent sales for current staff user
        $recentSales = Sale::with(['product.category'])
            ->where('user_id', $userId)
            ->latest('created_at')
            ->limit(10)
            ->get()
            ->map(function ($sale) {
                return [
                    'id' => $sale->id,
                    'product_name' => $sale->product_name,
                    'product' => [
                        'id' => $sale->product?->id,
                        'name' => $sale->product?->name,
                        'category' => [
                            'id' => $sale->product?->category?->id,
                            'name' => $sale->product?->category?->name,
                        ],
                    ],
                    'quantity_sold' => $sale->quantity ?? $sale->quantity_sold,
                    'revenue' => $sale->revenue,
                    'sold_at' => $sale->sold_at,
                ];
            });

        return [
            'monthlySalesCount' => $monthlySalesCount,
            'todaySalesCount' => $todaySalesCount,
            'todayRevenue' => $todayRevenue,
            'todayItemsSold' => $todayItemsSold,
            'averageSale' => $averageSale,
            'totalRevenue' => $totalRevenue,
            'totalProducts' => $totalProducts,
            'lowStockProducts' => $lowStockProducts,
            'recentSales' => $recentSales,
            'chartData' => $last30Days,
            'dailyItemsSold' => $dailyItemsSold,
            'inventoryStatus' => [
                'inStock' => $inStockCount,
                'lowStock' => $lowStockCount,
                'outOfStock' => $outOfStockCount
            ],
            'userRole' => $user?->role
        ];
    }
}
