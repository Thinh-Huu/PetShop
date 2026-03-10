<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DonHang;
use App\Models\KhachHang;
use App\Models\DichVuSanPham;
use App\Models\ThanhToan;
use App\Models\ChiPhi;
use App\Models\ThuCung;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function index()
    {
        // Trả về view rỗng, data sẽ load qua API
        return view('admin.dashboard');
    }

    /**
     * API: Get dashboard statistics
     */
    public function getDashboardStats()
    {
        try {
            $stats = [
                'orders' => DonHang::count(),
                'customers' => KhachHang::count(),
                'products' => DichVuSanPham::count(),
                'pets' => ThuCung::count(),
                // Use order totals for completed orders (TrangThaiDonHang = 'Hoàn thành')
                'revenue' => DonHang::where('TrangThaiDonHang', 'Hoàn thành')->sum('TongTien'),
                'expenses' => ChiPhi::sum('SoTien'),
            ];
            
            $stats['profit'] = $stats['revenue'] - $stats['expenses'];

            return response()->json([
                'success' => true,
                'data' => $stats
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * API: Get recent orders for dashboard
     */
    public function getRecentOrders()
    {
        try {
            $recentOrders = DonHang::with(['khachhang.taikhoan'])
                ->orderByDesc('DonHangID')
                ->limit(10)
                ->get();

            return response()->json([
                'success' => true,
                'data' => $recentOrders
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * API: Get revenue chart data (monthly)
     */
    public function getRevenueChart()
    {
        try {
            $revenueByMonth = [];
            $expensesByMonth = [];
            $monthLabels = [];
            
            for ($i = 11; $i >= 0; $i--) {
                $month = Carbon::now()->subMonths($i);
                $monthLabels[] = $month->format('m/Y');
                
                // Use completed orders totals for monthly revenue (TrangThaiDonHang = 'Hoàn thành')
                $monthRevenue = DonHang::where('TrangThaiDonHang', 'Hoàn thành')
                    ->whereYear('NgayDat', $month->year)
                    ->whereMonth('NgayDat', $month->month)
                    ->sum('TongTien');
                $revenueByMonth[] = $monthRevenue;
                
                $monthExpense = ChiPhi::whereYear('NgayChiPhi', $month->year)
                    ->whereMonth('NgayChiPhi', $month->month)
                    ->sum('SoTien');
                $expensesByMonth[] = $monthExpense;
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'labels' => $monthLabels,
                    'revenue' => $revenueByMonth,
                    'expenses' => $expensesByMonth
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * API: Get daily revenue (last 7 days)
     */
    public function getDailyRevenue()
    {
        try {
            $revenueByDay = [];
            $dayLabels = [];
            
            for ($i = 6; $i >= 0; $i--) {
                $day = Carbon::now()->subDays($i);
                $dayLabels[] = $day->format('d/m');
                
                // Use completed orders totals for daily revenue (orders placed on that day)
                $dayRevenue = DonHang::where('TrangThaiDonHang', 'Hoàn thành')
                    ->whereDate('NgayDat', $day->toDateString())
                    ->sum('TongTien');
                $revenueByDay[] = $dayRevenue;
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'labels' => $dayLabels,
                    'revenue' => $revenueByDay
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * API: Get top selling products
     */
    public function getTopProducts()
    {
        try {
            $topProducts = DB::table('ChiTietDonHang')
                ->join('DichVu_SanPham', 'ChiTietDonHang.DV_SPID', '=', 'DichVu_SanPham.DV_SPID')
                ->select('DichVu_SanPham.Ten as TenSP', DB::raw('SUM(ChiTietDonHang.SoLuong) as total_sold'))
                ->groupBy('DichVu_SanPham.DV_SPID', 'DichVu_SanPham.Ten')
                ->orderByDesc('total_sold')
                ->limit(5)
                ->get();

            return response()->json([
                'success' => true,
                'data' => $topProducts
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * API: Get orders by status
     */
    public function getOrdersByStatus()
    {
        try {
            $ordersByStatus = DonHang::select('TrangThaiDonHang as TrangThaiDH', DB::raw('COUNT(*) as count'))
                ->groupBy('TrangThaiDonHang')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $ordersByStatus
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * API: Get expenses by type
     */
    public function getExpensesByType()
    {
        try {
            $expensesByType = ChiPhi::select('LoaiChiPhi', DB::raw('SUM(SoTien) as total'))
                ->groupBy('LoaiChiPhi')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $expensesByType
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * API: Get new customers by month (last 12 months)
     */
    public function getNewCustomers()
    {
        try {
            $newCustomersByMonth = [];
            $monthLabels = [];

            $totalCustomers = KhachHang::count();

            // If khachhang table has created_at, use real counts per month
            if (Schema::hasColumn('khachhang', 'created_at')) {
                for ($i = 11; $i >= 0; $i--) {
                    $month = Carbon::now()->subMonths($i);
                    $monthLabels[] = $month->format('m/Y');

                    $count = KhachHang::whereYear('created_at', $month->year)
                        ->whereMonth('created_at', $month->month)
                        ->count();
                    $newCustomersByMonth[] = $count;
                }
            } else {
                // Fallback: distribute total customers evenly (or use 0 if none)
                $avgPerMonth = $totalCustomers > 0 ? round($totalCustomers / 12) : 0;
                for ($i = 11; $i >= 0; $i--) {
                    $month = Carbon::now()->subMonths($i);
                    $monthLabels[] = $month->format('m/Y');
                    $newCustomersByMonth[] = $avgPerMonth;
                }
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'labels' => $monthLabels,
                    'data' => $newCustomersByMonth
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Legacy method - kept for backward compatibility
     * Now returns minimal data, actual data loaded via API
     */
    public function indexLegacy()
    {
        // Thống kê tổng quan
        $orders = DonHang::count();
        $customers = KhachHang::count();
        $products = DichVuSanPham::count();
        $pets = ThuCung::count();
        // For legacy view use completed orders totals as revenue
        $revenue = DonHang::where('TrangThaiDonHang', 3)->sum('TongTien');
        $expenses = ChiPhi::sum('SoTien');
        $profit = $revenue - $expenses;

        // Doanh thu theo tháng (12 tháng gần nhất)
        $revenueByMonth = [];
        $expensesByMonth = [];
        $monthLabels = [];
        
        for ($i = 11; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $monthLabels[] = $month->format('m/Y');
            
            $monthRevenue = ThanhToan::whereYear('NgayThanhToan', $month->year)
                ->whereMonth('NgayThanhToan', $month->month)
                ->sum('SoTienTT');
            $revenueByMonth[] = $monthRevenue;
            
            $monthExpense = ChiPhi::whereYear('NgayChiPhi', $month->year)
                ->whereMonth('NgayChiPhi', $month->month)
                ->sum('SoTien');
            $expensesByMonth[] = $monthExpense;
        }

        // Top 5 sản phẩm bán chạy
        $topProducts = DB::table('ChiTietDonHang')
            ->join('DichVu_SanPham', 'ChiTietDonHang.DV_SPID', '=', 'DichVu_SanPham.DV_SPID')
            ->select('DichVu_SanPham.Ten as TenSP', DB::raw('SUM(ChiTietDonHang.SoLuong) as total_sold'))
            ->groupBy('DichVu_SanPham.DV_SPID', 'DichVu_SanPham.Ten')
            ->orderByDesc('total_sold')
            ->limit(5)
            ->get();

        // Chi phí theo loại
        $expensesByType = ChiPhi::select('LoaiChiPhi', DB::raw('SUM(SoTien) as total'))
            ->groupBy('LoaiChiPhi')
            ->get();

        // Đơn hàng theo trạng thái
        $ordersByStatus = DonHang::select('TrangThaiDonHang as TrangThaiDH', DB::raw('COUNT(*) as count'))
            ->groupBy('TrangThaiDonHang')
            ->get();

        // Doanh thu 7 ngày gần nhất
        $revenueByDay = [];
        $dayLabels = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $day = Carbon::now()->subDays($i);
            $dayLabels[] = $day->format('d/m');
            
            $dayRevenue = ThanhToan::whereDate('NgayThanhToan', $day->toDateString())
                ->sum('SoTienTT');
            $revenueByDay[] = $dayRevenue;
        }

        // Khách hàng mới theo tháng
        // Note: Bảng KhachHang không có cột created_at, nên dùng dữ liệu tổng số hiện tại
        $newCustomersByMonth = [];
        $totalCustomers = $customers;
        $avgPerMonth = $totalCustomers > 0 ? round($totalCustomers / 12) : 0;
        
        for ($i = 11; $i >= 0; $i--) {
            // Dùng dữ liệu ước lượng hoặc có thể để 0 nếu không có dữ liệu thực
            $newCustomersByMonth[] = $avgPerMonth;
        }

        return view('admin.dashboard', compact(
            'orders', 
            'customers', 
            'products', 
            'pets',
            'revenue', 
            'expenses',
            'profit',
            'revenueByMonth',
            'expensesByMonth',
            'monthLabels',
            'topProducts',
            'expensesByType',
            'ordersByStatus',
            'revenueByDay',
            'dayLabels',
            'newCustomersByMonth'
        ));
    }
}