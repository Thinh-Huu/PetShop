<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ThanhToan;
use App\Models\DonHang;
use Illuminate\Support\Facades\Schema;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Request $req)
    {
        $type = $req->get('type', 'day'); // day, week, month, quarter
        $startDate = $req->get('start_date');
        $endDate = $req->get('end_date');

        // Set default date range if not provided
        if (!$startDate || !$endDate) {
            $endDate = Carbon::now()->format('Y-m-d');
            switch($type) {
                case 'day':
                    $startDate = Carbon::now()->subDays(30)->format('Y-m-d');
                    break;
                case 'week':
                    $startDate = Carbon::now()->subWeeks(12)->format('Y-m-d');
                    break;
                case 'month':
                    $startDate = Carbon::now()->subMonths(12)->format('Y-m-d');
                    break;
                case 'quarter':
                    $startDate = Carbon::now()->subYears(2)->format('Y-m-d');
                    break;
            }
        }

        // Use DonHang (orders) instead of ThanhToan (payments) so reports reflect completed orders
        $query = DonHang::where('TrangThaiDonHang', 'Hoàn thành')
            ->whereBetween('NgayDat', [$startDate, $endDate]);

        switch($type) {
            case 'day':
                $data = $query->select(
                    DB::raw("DATE(NgayDat) as date_group"),
                    DB::raw("MAX(DATE_FORMAT(NgayDat, '%d/%m/%Y')) as label"),
                    DB::raw("SUM(TongTien) as total")
                )
                ->groupBy('date_group')
                ->orderBy('date_group', 'desc')
                ->get();
                break;

            case 'week':
                $data = $query->select(
                    DB::raw("YEAR(NgayDat) as year_group"),
                    DB::raw("WEEK(NgayDat, 1) as week_group"),
                    DB::raw("MAX(CONCAT('Tuần ', LPAD(WEEK(NgayDat, 1), 2, '0'), '/', YEAR(NgayDat))) as label"),
                    DB::raw("SUM(TongTien) as total")
                )
                ->groupBy('year_group', 'week_group')
                ->orderBy('year_group', 'desc')
                ->orderBy('week_group', 'desc')
                ->get();
                break;

            case 'month':
                $data = $query->select(
                    DB::raw("YEAR(NgayDat) as year_group"),
                    DB::raw("MONTH(NgayDat) as month_group"),
                    DB::raw("MAX(DATE_FORMAT(NgayDat, 'Tháng %m/%Y')) as label"),
                    DB::raw("SUM(TongTien) as total")
                )
                ->groupBy('year_group', 'month_group')
                ->orderBy('year_group', 'desc')
                ->orderBy('month_group', 'desc')
                ->get();
                break;

            case 'quarter':
                $data = $query->select(
                    DB::raw("YEAR(NgayDat) as year_group"),
                    DB::raw("QUARTER(NgayDat) as quarter_group"),
                    DB::raw("MAX(CONCAT('Quý ', QUARTER(NgayDat), '/', YEAR(NgayDat))) as label"),
                    DB::raw("SUM(TongTien) as total")
                )
                ->groupBy('year_group', 'quarter_group')
                ->orderBy('year_group', 'desc')
                ->orderBy('quarter_group', 'desc')
                ->get();
                break;
        }

        $totalRevenue = $data->sum('total');

        return view('admin.reports.index', compact('data', 'type', 'startDate', 'endDate', 'totalRevenue'));
    }

    public function export(Request $req)
    {
        $type = $req->get('type', 'day');
        $format = $req->get('format', 'excel'); // excel or word
        $startDate = $req->get('start_date');
        $endDate = $req->get('end_date');

        // Get data same as index
        if (!$startDate || !$endDate) {
            $endDate = Carbon::now()->format('Y-m-d');
            switch($type) {
                case 'day':
                    $startDate = Carbon::now()->subDays(30)->format('Y-m-d');
                    break;
                case 'week':
                    $startDate = Carbon::now()->subWeeks(12)->format('Y-m-d');
                    break;
                case 'month':
                    $startDate = Carbon::now()->subMonths(12)->format('Y-m-d');
                    break;
                case 'quarter':
                    $startDate = Carbon::now()->subYears(2)->format('Y-m-d');
                    break;
            }
        }

        // Use DonHang for export as well (only completed orders)
        $query = DonHang::where('TrangThaiDonHang', 'Hoàn thành')
            ->whereBetween('NgayDat', [$startDate, $endDate]);

        switch($type) {
            case 'day':
                $data = $query->select(
                    DB::raw("DATE(NgayDat) as date_group"),
                    DB::raw("MAX(DATE_FORMAT(NgayDat, '%d/%m/%Y')) as label"),
                    DB::raw("SUM(TongTien) as total")
                )
                ->groupBy('date_group')
                ->orderBy('date_group', 'asc')
                ->get();
                break;

            case 'week':
                $data = $query->select(
                    DB::raw("YEAR(NgayDat) as year_group"),
                    DB::raw("WEEK(NgayDat, 1) as week_group"),
                    DB::raw("MAX(CONCAT('Tuần ', LPAD(WEEK(NgayDat, 1), 2, '0'), '/', YEAR(NgayDat))) as label"),
                    DB::raw("SUM(TongTien) as total")
                )
                ->groupBy('year_group', 'week_group')
                ->orderBy('year_group', 'asc')
                ->orderBy('week_group', 'asc')
                ->get();
                break;

            case 'month':
                $data = $query->select(
                    DB::raw("YEAR(NgayDat) as year_group"),
                    DB::raw("MONTH(NgayDat) as month_group"),
                    DB::raw("MAX(DATE_FORMAT(NgayDat, 'Tháng %m/%Y')) as label"),
                    DB::raw("SUM(TongTien) as total")
                )
                ->groupBy('year_group', 'month_group')
                ->orderBy('year_group', 'asc')
                ->orderBy('month_group', 'asc')
                ->get();
                break;

            case 'quarter':
                $data = $query->select(
                    DB::raw("YEAR(NgayDat) as year_group"),
                    DB::raw("QUARTER(NgayDat) as quarter_group"),
                    DB::raw("MAX(CONCAT('Quý ', QUARTER(NgayDat), '/', YEAR(NgayDat))) as label"),
                    DB::raw("SUM(TongTien) as total")
                )
                ->groupBy('year_group', 'quarter_group')
                ->orderBy('year_group', 'asc')
                ->orderBy('quarter_group', 'asc')
                ->get();
                break;
        }

        $totalRevenue = $data->sum('total');

        if ($format === 'excel') {
            return $this->exportExcel($data, $type, $startDate, $endDate, $totalRevenue);
        } else {
            return $this->exportWord($data, $type, $startDate, $endDate, $totalRevenue);
        }
    }

    private function exportExcel($data, $type, $startDate, $endDate, $totalRevenue)
    {
        $filename = "bao-cao-doanh-thu-{$type}-" . date('Y-m-d') . ".csv";
        
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function() use ($data, $type, $startDate, $endDate, $totalRevenue) {
            $file = fopen('php://output', 'w');
            
            // Add BOM for UTF-8
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Header
            fputcsv($file, ['BÁO CÁO DOANH THU']);
            fputcsv($file, ['Loại báo cáo: ' . $this->getTypeLabel($type)]);
            fputcsv($file, ['Từ ngày: ' . $startDate . ' - Đến ngày: ' . $endDate]);
            fputcsv($file, ['Ngày xuất: ' . date('d/m/Y H:i:s')]);
            fputcsv($file, []);
            
            // Column headers
            fputcsv($file, ['Thời gian', 'Doanh thu (VNĐ)']);
            
            // Data
            foreach ($data as $row) {
                fputcsv($file, [
                    $row->label,
                    number_format($row->total, 0, ',', '.')
                ]);
            }
            
            // Total
            fputcsv($file, []);
            fputcsv($file, ['TỔNG CỘNG', number_format($totalRevenue, 0, ',', '.')]);
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function exportWord($data, $type, $startDate, $endDate, $totalRevenue)
    {
        $filename = "bao-cao-doanh-thu-{$type}-" . date('Y-m-d') . ".doc";
        
        $headers = [
            'Content-Type' => 'application/msword; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        // Format start/end dates to dd/mm/YYYY for human-readable output
        try {
            $fStart = Carbon::createFromFormat('Y-m-d', $startDate)->format('d/m/Y');
        } catch (\Exception $e) {
            $fStart = $startDate;
        }
        try {
            $fEnd = Carbon::createFromFormat('Y-m-d', $endDate)->format('d/m/Y');
        } catch (\Exception $e) {
            $fEnd = $endDate;
        }

        // Additional summary metrics
        $orderCount = DonHang::whereBetween('NgayDat', [$startDate, $endDate])->where('TrangThaiDonHang', 'Hoàn thành')->count();
        $averageOrder = $orderCount > 0 ? round($totalRevenue / $orderCount) : 0;

        // Top 5 products in the period (by quantity) — we only need product name and qty (NET)
        $topProducts = DB::table('chitietdonhang as c')
            ->join('donhang as d', 'c.DonHangID', '=', 'd.DonHangID')
            ->join('dichvu_sanpham as p', 'c.DV_SPID', '=', 'p.DV_SPID')
            ->whereBetween('d.NgayDat', [$startDate, $endDate])
            ->where('d.TrangThaiDonHang', 'Hoàn thành')
            ->select('p.Ten as product_name', DB::raw('SUM(c.SoLuong) as qty'))
            ->groupBy('p.DV_SPID', 'p.Ten')
            ->orderByDesc('qty')
            ->limit(5)
            ->get();

        // Payment method breakdown (based on ThanhToan joined to DonHang) — show orders with payments and total paid
        // The payments are stored in `hoadon` table (model ThanhToan maps to it)
        $paymentBreakdown = DB::table('hoadon as h')
            ->join('donhang as d', 'h.DonHangID', '=', 'd.DonHangID')
            ->whereBetween('d.NgayDat', [$startDate, $endDate])
            ->where('d.TrangThaiDonHang', 'Hoàn thành')
            ->select('h.HinhThucTT as method', DB::raw('COUNT(DISTINCT h.DonHangID) as orders'), DB::raw('SUM(h.SoTienTT) as total'))
            ->groupBy('h.HinhThucTT')
            ->orderByDesc('total')
            ->get();

        // Top customers (by total spent in DonHang.TongTien)
        $topCustomers = DB::table('donhang as d')
            ->join('khachhang as k', 'd.KhachHangID', '=', 'k.KhachHangID')
            ->whereBetween('d.NgayDat', [$startDate, $endDate])
            ->where('d.TrangThaiDonHang', 'Hoàn thành')
            ->select('k.HoTen as customer_name', DB::raw('SUM(d.TongTien) as total_spent'), DB::raw('COUNT(*) as orders'))
            ->groupBy('k.KhachHangID', 'k.HoTen')
            ->orderByDesc('total_spent')
            ->limit(5)
            ->get();

        $html = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:w="urn:schemas-microsoft-com:office:word" xmlns="http://www.w3.org/TR/REC-html40">'
            . '<head><meta charset="UTF-8"></head>'
            . '<body>'
            . '<h2 style="text-align: center;">BÁO CÁO DOANH THU</h2>'
            . '<p><strong>Loại báo cáo:</strong> ' . $this->getTypeLabel($type) . '</p>'
            . '<p><strong>Thời gian:</strong> Từ ' . $fStart . ' đến ' . $fEnd . '</p>'
            . '<p><strong>Ngày xuất:</strong> ' . date('d/m/Y H:i:s') . '</p>'
            . '<br>'
            . '<h3>Tổng quan</h3>'
            . '<ul>'
            . '<li><strong>Tổng doanh thu:</strong> ' . number_format($totalRevenue, 0, ',', '.') . ' VNĐ</li>'
            . '<li><strong>Tổng đơn hàng trong kỳ:</strong> ' . number_format($orderCount, 0, ',', '.') . '</li>'
            . '<li><strong>Giá trị đơn hàng trung bình:</strong> ' . number_format($averageOrder, 0, ',', '.') . ' VNĐ</li>'
            . '</ul>'
            . '<br>'
            . '<h3>Chi tiết theo ' . $this->getTypeLabel($type) . '</h3>'
            . '<table border="1" cellpadding="5" cellspacing="0" style="border-collapse: collapse; width: 100%;">'
            . '<thead><tr style="background-color: #4CAF50; color: white;">'
            . '<th>Thời gian</th><th>Doanh thu (VNĐ)</th><th>Tỷ lệ</th></tr></thead><tbody>';

        foreach ($data as $row) {
            $pct = $totalRevenue > 0 ? round(($row->total / $totalRevenue) * 100, 1) : 0;
            $html .= '<tr>'
                . '<td>' . $row->label . '</td>'
                . '<td style="text-align: right;">' . number_format($row->total, 0, ',', '.') . '</td>'
                . '<td style="text-align: center;">' . $pct . '%</td>'
                . '</tr>';
        }

        $html .= '</tbody><tfoot><tr style="font-weight: bold; background-color: #f2f2f2;"><td>TỔNG CỘNG</td><td style="text-align: right;">' . number_format($totalRevenue, 0, ',', '.') . '</td><td style="text-align: center;">100%</td></tr></tfoot></table>';

        // Payment methods breakdown
        $html .= '<br><h3>Phân loại theo phương thức thanh toán</h3>'
            . '<table border="1" cellpadding="5" cellspacing="0" style="border-collapse: collapse; width: 100%;">'
            . '<thead><tr style="background-color:#6a1b9a; color: white;"><th>Phương thức</th><th>Số đơn (có thanh toán)</th><th>Tổng tiền (VNĐ)</th></tr></thead><tbody>';

        if ($paymentBreakdown->count() > 0) {
            foreach ($paymentBreakdown as $pm) {
                $html .= '<tr>'
                    . '<td>' . ($pm->method ?: 'Không xác định') . '</td>'
                    . '<td style="text-align: center;">' . number_format($pm->orders, 0, ',', '.') . '</td>'
                    . '<td style="text-align: right;">' . number_format($pm->total, 0, ',', '.') . '</td>'
                    . '</tr>';
            }
        } else {
            $html .= '<tr><td colspan="3" class="text-center">Không có dữ liệu</td></tr>';
        }

        $html .= '</tbody></table>';

        // Top products table
        $html .= '<br><h3>Top 5 sản phẩm (theo số lượng)</h3>'
            . '<table border="1" cellpadding="5" cellspacing="0" style="border-collapse: collapse; width: 100%;">'
            . '<thead><tr style="background-color:#2196F3; color: white;"><th>Sản phẩm</th><th>Số lượng</th></tr></thead><tbody>';

        if ($topProducts->count() > 0) {
            foreach ($topProducts as $p) {
                $html .= '<tr>'
                    . '<td>' . $p->product_name . '</td>'
                    . '<td style="text-align: center;">' . number_format($p->qty, 0, ',', '.') . '</td>'
                    . '</tr>';
            }
        } else {
            $html .= '<tr><td colspan="2" class="text-center">Không có dữ liệu</td></tr>';
        }

        $html .= '</tbody></table>';

        // Top customers table
        $html .= '<br><h3>Top 5 khách hàng (theo tổng chi tiêu)</h3>'
            . '<table border="1" cellpadding="5" cellspacing="0" style="border-collapse: collapse; width: 100%;">'
            . '<thead><tr style="background-color:#ff9800; color: white;"><th>Khách hàng</th><th>Số đơn</th><th>Tổng chi tiêu (VNĐ)</th></tr></thead><tbody>';

        if ($topCustomers->count() > 0) {
            foreach ($topCustomers as $c) {
                $html .= '<tr>'
                    . '<td>' . ($c->customer_name ?: 'Khách vãng lai') . '</td>'
                    . '<td style="text-align: center;">' . number_format($c->orders, 0, ',', '.') . '</td>'
                    . '<td style="text-align: right;">' . number_format($c->total_spent, 0, ',', '.') . '</td>'
                    . '</tr>';
            }
        } else {
            $html .= '<tr><td colspan="3" class="text-center">Không có dữ liệu</td></tr>';
        }

        $html .= '</tbody></table>';

        $html .= '</body></html>';

        return response($html, 200, $headers);
    }

    private function getTypeLabel($type)
    {
        $labels = [
            'day' => 'Theo ngày',
            'week' => 'Theo tuần',
            'month' => 'Theo tháng',
            'quarter' => 'Theo quý'
        ];
        return $labels[$type] ?? 'Theo ngày';
    }
}