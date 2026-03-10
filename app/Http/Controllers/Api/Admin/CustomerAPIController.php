<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\KhachHang;
use App\Models\TaiKhoan;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Schema;

class CustomerAPIController extends Controller
{
    /**
     * Get all customers with pagination
     */
    public function index(Request $request)
    {
        try {
            $perPage = $request->get('per_page', 15);
            $search = $request->get('search', '');
            
            $query = KhachHang::with(['taikhoan', 'thucungs', 'donhangs']);
            
                        // Search filter - the DB column for shipping address is DiaChiGiaoHang in this project.
                        // Keep accepting 'DiaChi' as a search term for backward compatibility.
                        if ($search) {
                $query->where(function($q) use ($search) {
                    // khachhang table does not have SoDienThoai column; search phone/email via related taikhoan
                    $q->where('HoTen', 'like', "%{$search}%")
                        ->orWhere('DiaChiGiaoHang', 'like', "%{$search}%")
                        ->orWhereHas('taikhoan', function($q2) use ($search) {
                            $q2->where('Email', 'like', "%{$search}%")
                               ->orWhere('SoDienThoai', 'like', "%{$search}%");
                        });
                });
                        }
            
            $customers = $query->paginate($perPage);
            
            // Add statistics for each customer and ensure the frontend-friendly 'DiaChi' key exists
            $customers->getCollection()->transform(function($customer) {
                $customer->total_pets = $customer->thucungs->count();
                $customer->total_orders = $customer->donhangs->count();
                $customer->total_spent = $customer->donhangs->where('TrangThaiDonHang', 'Hoàn thành')->sum('TongTien');
                // Provide a backward-compatible 'DiaChi' alias mapped to DiaChiGiaoHang
                $customer->DiaChi = $customer->DiaChiGiaoHang ?? null;
                return $customer;
            });
            
            return response()->json([
                'success' => true,
                'data' => $customers->items(),
                'pagination' => [
                    'current_page' => $customers->currentPage(),
                    'last_page' => $customers->lastPage(),
                    'per_page' => $customers->perPage(),
                    'total' => $customers->total(),
                    'from' => $customers->firstItem(),
                    'to' => $customers->lastItem()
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
     * Get customer by ID with details
     */
    public function show($id)
    {
        try {
            // Load customer and related data explicitly to avoid missing nested relations
            $customer = KhachHang::with(['taikhoan'])->findOrFail($id);

            // Load pets with breed
            $thucungs = $customer->thucungs()->with('giongloai')->get();

            // Load orders with details and related product info
            $donhangs = $customer->donhangs()->with(['chitietdonhang' => function($q) {
                $q->with(['sanpham']);
            }])->orderByDesc('NgayDat')->get();

            // Load appointments with service info
            $datlich = $customer->datlich()->with('dichvu')->orderByDesc('ThoiGianHen')->get();

            // Add statistics
            $customer->thucungs = $thucungs;
            $customer->donhangs = $donhangs;
            $customer->datlich = $datlich;

            $customer->total_pets = $thucungs->count();
            $customer->total_orders = $donhangs->count();
            $customer->total_spent = $donhangs->where('TrangThaiDonHang', 'Hoàn thành')->sum('TongTien');
            $customer->total_appointments = $datlich->count();

            // provide compatibility alias for address
            $customer->DiaChi = $customer->DiaChiGiaoHang ?? null;

            // Ensure we return plain arrays/objects that the frontend expects
            return response()->json([
                'success' => true,
                'data' => $customer
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Customer not found'
            ], 404);
        }
    }

    /**
     * Update customer info
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'HoTen' => 'required|string|max:255',
            'SoDienThoai' => 'nullable|string|max:20',
            // Accept both keys from the client; we'll write to DiaChiGiaoHang in DB
            'DiaChi' => 'nullable|string',
            'DiaChiGiaoHang' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $customer = KhachHang::findOrFail($id);

            // Normalize address fields: prefer explicit DiaChiGiaoHang, fall back to DiaChi if provided
            $addr = $request->get('DiaChiGiaoHang');
            if (is_null($addr) && $request->filled('DiaChi')) {
                $addr = $request->get('DiaChi');
            }

            // Build update payload for KhachHang only with columns that exist.
            $updateData = [
                'HoTen' => $request->HoTen,
                // only write DiaChiGiaoHang to DB (this is the actual column)
                'DiaChiGiaoHang' => $addr
            ];

            // If the khachhang table actually has a SoDienThoai column, update it there.
            if (Schema::hasColumn('khachhang', 'SoDienThoai')) {
                $updateData['SoDienThoai'] = $request->SoDienThoai;
                $customer->update($updateData);
            } else {
                // Persist to customer table (without phone) then sync phone to taikhoan if provided
                $customer->update($updateData);

                if ($request->filled('SoDienThoai')) {
                    // Ensure related taikhoan exists before updating
                    if ($customer->taikhoan) {
                        $customer->taikhoan->SoDienThoai = $request->SoDienThoai;
                        $customer->taikhoan->save();
                    }
                }
            }

            // Reload with relationships
            $customer->load('taikhoan', 'thucungs', 'donhangs');
            // provide compatibility alias
            $customer->DiaChi = $customer->DiaChiGiaoHang ?? null;

            return response()->json([
                'success' => true,
                'message' => 'Customer updated successfully',
                'data' => $customer
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete customer
     */
    public function destroy($id)
    {
        try {
            $customer = KhachHang::findOrFail($id);
            
            // Check if customer has orders
            if ($customer->donhangs()->count() > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không thể xóa khách hàng đã có đơn hàng'
                ], 400);
            }
            
            $customer->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Customer deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get customer statistics
     */
    public function getStatistics()
    {
        try {
                        // Count new customers this month based on TaiKhoan NgayTao (schema uses NgayTao instead of created_at)
                        $newThisMonth = KhachHang::whereHas('taikhoan', function($q) {
                                $q->whereYear('NgayTao', date('Y'))
                                    ->whereMonth('NgayTao', date('m'));
                        })->count();

            // Count active customers (placed orders in last 3 months)
            $activeCustomers = KhachHang::whereHas('donhangs', function($q) {
                $q->where('NgayDat', '>=', now()->subMonths(3));
            })->count();

            $stats = [
                'total' => KhachHang::count(),
                'new_this_month' => $newThisMonth,
                'with_orders' => KhachHang::has('donhangs')->count(),
                'with_pets' => KhachHang::has('thucungs')->count(),
                'active' => $activeCustomers
            ];
            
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
