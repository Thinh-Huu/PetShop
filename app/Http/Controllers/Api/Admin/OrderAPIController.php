<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DonHang;
use App\Models\ChiTietDonHang;
use App\Models\TonKho;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrderAPIController extends Controller
{
    /**
     * Get all orders with pagination
     */
    public function index(Request $request)
    {
        try {
            $perPage = $request->get('per_page', 10);
            $search = $request->get('search', '');
            $status = $request->get('status');

            $query = DonHang::with(['khachhang.taikhoan', 'chitietdonhang.sanpham', 'nhanvienxuly.taikhoan']);

            // Search filter
            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('DonHangID', 'like', "%{$search}%")
                        ->orWhereHas('khachhang', function ($q) use ($search) {
                            $q->where('HoTen', 'like', "%{$search}%")
                                ->orWhereHas('taikhoan', function ($q2) use ($search) {
                                    $q2->where('SoDienThoai', 'like', "%{$search}%")
                                        ->orWhere('Email', 'like', "%{$search}%");
                                });
                        });
                });
            }

            // Status filter - accept numeric or textual status
            if ($status) {
                // Model stores status as string values (enum/text). If numeric provided, filter by numeric as-is
                if (is_numeric($status)) {
                    $query->where('TrangThaiDonHang', (int)$status);
                } else {
                    // Filter by the textual status directly
                    $query->where('TrangThaiDonHang', $status);
                }
            }

            // Ordering: default newest (DonHangID desc). Allow `order=oldest` for ascending.
            $order = $request->get('order', 'newest');
            if ($order === 'oldest') {
                $query = $query->orderBy('DonHangID', 'asc');
            } else {
                $query = $query->orderBy('DonHangID', 'desc');
            }

            $orders = $query->paginate($perPage);

            return response()->json([
                'success' => true,
                'data' => $orders->items(),
                'pagination' => [
                    'current_page' => $orders->currentPage(),
                    'last_page' => $orders->lastPage(),
                    'per_page' => $orders->perPage(),
                    'total' => $orders->total(),
                    'from' => $orders->firstItem(),
                    'to' => $orders->lastItem()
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
     * Get order by ID
     */
    public function show($id)
    {
        try {
            $order = DonHang::with([
                'khachhang.taikhoan',
                'chitietdonhang.sanpham.loai',
                'thanhtoan',
                'nhanvienxuly.taikhoan'
            ])->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $order
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found'
            ], 404);
        }
    }

    /**
     * Update order status
     */
    public function updateStatus(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'TrangThaiDonHang' => 'required|in:Chờ xác nhận,Đang xử lý,Đã giao,Hoàn thành,Đã hủy'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            $order = DonHang::with(['chitietdonhang.sanpham'])->findOrFail($id);
            $oldStatus = $order->TrangThaiDonHang;
            $newStatus = $request->TrangThaiDonHang;

            // Normalize status để so sánh (xử lý cả số và text)
            $statusMap = [
                1 => 'Chờ xác nhận',
                2 => 'Đang xử lý',
                3 => 'Hoàn thành',
                4 => 'Đã hủy',
                'Chờ xác nhận' => 'Chờ xác nhận',
                'Đang xử lý' => 'Đang xử lý',
                'Hoàn thành' => 'Hoàn thành',
                'Đã hủy' => 'Đã hủy'
            ];

            $oldStatusText = is_numeric($oldStatus) ? ($statusMap[$oldStatus] ?? $oldStatus) : ($oldStatus ?? '');
            $newStatusText = is_numeric($newStatus) ? ($statusMap[$newStatus] ?? $newStatus) : ($newStatus ?? '');

            $stockChanges = []; // Track stock changes for response

            // Nếu chuyển sang "Hoàn thành", giảm tồn kho
            if ($newStatusText == 'Hoàn thành' && $oldStatusText != 'Hoàn thành') {
                Log::info("Đơn hàng #{$id}: Chuyển từ '{$oldStatusText}' sang 'Hoàn thành' - Bắt đầu giảm tồn kho");

                foreach ($order->chitietdonhang as $item) {
                    $product = $item->sanpham;
                    $productName = $product ? $product->Ten : "ID: {$item->DV_SPID}";

                    $tonkho = TonKho::where('DV_SPID', $item->DV_SPID)->first();

                    // Nếu chưa có tồn kho, tạo mới với số lượng 0
                    if (!$tonkho) {
                        $tonkho = TonKho::create([
                            'DV_SPID' => $item->DV_SPID,
                            'SoLuongTon' => 0,
                            'ViTri' => ''
                        ]);
                        Log::warning("Tạo mới bản ghi tồn kho cho sản phẩm '{$productName}' (ID: {$item->DV_SPID}) với số lượng = 0");
                    }

                    $oldQty = $tonkho->SoLuongTon;
                    $newQty = max(0, $tonkho->SoLuongTon - $item->SoLuong);
                    $tonkho->SoLuongTon = $newQty;
                    $tonkho->save();

                    // Refresh để đảm bảo dữ liệu mới nhất
                    $tonkho->refresh();

                    $stockChanges[] = [
                        'product_id' => $item->DV_SPID,
                        'product_name' => $productName,
                        'quantity_sold' => $item->SoLuong,
                        'old_stock' => $oldQty,
                        'new_stock' => $tonkho->SoLuongTon
                    ];

                    Log::info("✓ Giảm tồn kho - '{$productName}': Đã bán {$item->SoLuong}, Còn lại: {$oldQty} → {$tonkho->SoLuongTon}");
                }

                Log::info("Đơn hàng #{$id}: Hoàn tất giảm tồn kho cho " . count($stockChanges) . " sản phẩm");
            }

            // Nếu hủy đơn hàng đã hoàn thành, hoàn trả tồn kho
            if ($newStatusText == 'Đã hủy' && $oldStatusText == 'Hoàn thành') {
                Log::info("Đơn hàng #{$id}: Hủy đơn đã hoàn thành - Bắt đầu hoàn trả tồn kho");

                foreach ($order->chitietdonhang as $item) {
                    $product = $item->sanpham;
                    $productName = $product ? $product->Ten : "ID: {$item->DV_SPID}";

                    $tonkho = TonKho::where('DV_SPID', $item->DV_SPID)->first();
                    if ($tonkho) {
                        $oldQty = $tonkho->SoLuongTon;
                        $tonkho->SoLuongTon += $item->SoLuong;
                        $tonkho->save();

                        // Refresh để đảm bảo dữ liệu mới nhất
                        $tonkho->refresh();

                        $stockChanges[] = [
                            'product_id' => $item->DV_SPID,
                            'product_name' => $productName,
                            'quantity_restored' => $item->SoLuong,
                            'old_stock' => $oldQty,
                            'new_stock' => $tonkho->SoLuongTon
                        ];

                        Log::info("✓ Hoàn trả tồn kho - '{$productName}': Hoàn trả {$item->SoLuong}, Còn lại: {$oldQty} → {$tonkho->SoLuongTon}");
                    } else {
                        Log::warning("Không tìm thấy bản ghi tồn kho cho sản phẩm '{$productName}' (ID: {$item->DV_SPID}) khi hoàn trả");
                    }
                }

                Log::info("Đơn hàng #{$id}: Hoàn tất hoàn trả tồn kho cho " . count($stockChanges) . " sản phẩm");
            }

            $order->TrangThaiDonHang = $newStatus;
            $order->save();

            // Reload with relationships
            $order->load('khachhang.taikhoan');

            DB::commit();

            $message = "Cập nhật trạng thái đơn hàng thành công";
            if (!empty($stockChanges)) {
                if ($newStatusText == 'Hoàn thành') {
                    $message .= " - Đã giảm tồn kho cho " . count($stockChanges) . " sản phẩm";
                } else if ($newStatusText == 'Đã hủy') {
                    $message .= " - Đã hoàn trả tồn kho cho " . count($stockChanges) . " sản phẩm";
                }
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => $order,
                'stock_changes' => $stockChanges // Thêm thông tin chi tiết thay đổi tồn kho
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Lỗi khi cập nhật trạng thái đơn hàng #{$id}: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Lỗi: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete order
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            // Delete order details first
            ChiTietDonHang::where('DonHangID', $id)->delete();

            // Delete order
            $order = DonHang::findOrFail($id);
            $order->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Order deleted successfully'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get order statistics
     */
    public function getStatistics()
    {
        try {
            // Group counts by numeric status and map to friendly keys using DonHang::STATUS_MAP
            $grouped = DonHang::select('TrangThaiDonHang as s', DB::raw('COUNT(*) as count'))
                ->groupBy('TrangThaiDonHang')
                ->get()
                ->keyBy('s');

            // Initialize keys
            $stats = [
                'total' => DonHang::count(),
                'pending' => 0,
                'processing' => 0,
                'shipped' => 0,
                'completed' => 0,
                'cancelled' => 0,
                'total_revenue' => 0
            ];

            // Count grouped by textual status (model stores textual enum values)
            foreach ($grouped as $statusValue => $row) {
                $statusText = (string)$statusValue;
                switch ($statusText) {
                    case 'Chờ xác nhận':
                        $stats['pending'] = (int)$row->count;
                        break;
                    case 'Đang xử lý':
                        $stats['processing'] = (int)$row->count;
                        break;
                    case 'Đã giao':
                        $stats['shipped'] = (int)$row->count;
                        break;
                    case 'Hoàn thành':
                        $stats['completed'] = (int)$row->count;
                        break;
                    case 'Đã hủy':
                        $stats['cancelled'] = (int)$row->count;
                        break;
                    default:
                        // ignore other status values
                        break;
                }
            }

            // total revenue from completed orders (status text 'Hoàn thành')
            $stats['total_revenue'] = DonHang::where('TrangThaiDonHang', 'Hoàn thành')->sum('TongTien');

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
}
