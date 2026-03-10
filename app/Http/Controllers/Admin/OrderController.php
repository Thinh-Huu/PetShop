<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DonHang;
use App\Models\KhachHang;
use App\Models\DichVuSanPham;
use App\Models\ChiTietDonHang;
use App\Models\NhanVien;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /**
     * Display a listing of orders for admin web interface
     */
    public function index(Request $request)
    {
        $query = DonHang::with(['khachhang.taikhoan', 'chitietdonhang.sanpham']);

        // Search filter
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('DonHangID', 'like', "%{$search}%")
                    ->orWhereHas('khachhang', function ($q) use ($search) {
                        $q->where('HoTen', 'like', "%{$search}%");
                    });
            });
        }

        // Status filter
        if ($request->has('status') && $request->status) {
            $query->where('TrangThaiDonHang', $request->status);
        }

        $orders = $query->orderBy('DonHangID', 'desc')->paginate(20);

        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Display order details
     */
    public function show($id)
    {
        $order = DonHang::with([
            'khachhang.taikhoan',
            'chitietdonhang.sanpham.tonkho',
            'thanhtoan',
            'nhanvienxuly.taikhoan'
        ])->findOrFail($id);

        return view('admin.orders.show', compact('order'));
    }

    /**
     * Update order - delegates to API
     */
    public function update(Request $request, $id)
    {
        // This delegates to the API controller for actual business logic
        $apiController = new \App\Http\Controllers\Api\Admin\OrderAPIController();
        $response = $apiController->updateStatus($request, $id);

        $data = $response->getData();

        if ($data->success) {
            return redirect()->route('admin.orders.show', $id)
                ->with('success', $data->message);
        } else {
            return redirect()->back()
                ->with('error', $data->message ?? 'Cập nhật thất bại');
        }
    }

    /**
     * Print order invoice
     */
    public function print($id)
    {
        $order = DonHang::with([
            'khachhang.taikhoan',
            'chitietdonhang.sanpham',
            'thanhtoan',
            'nhanvienxuly.taikhoan'
        ])->findOrFail($id);

        return view('admin.orders.print', compact('order'));
    }

    /**
     * Delete order - delegates to API
     */
    public function destroy($id)
    {
        $apiController = new \App\Http\Controllers\Api\Admin\OrderAPIController();
        $response = $apiController->destroy($id);

        $data = $response->getData();

        if ($data->success) {
            return redirect()->route('admin.orders.index')
                ->with('success', 'Xóa đơn hàng thành công');
        } else {
            return redirect()->back()
                ->with('error', $data->message ?? 'Xóa thất bại');
        }
    }

    /**
     * Search orders (AJAX endpoint)
     */
    public function search(Request $request)
    {
        $search = $request->get('q', '');
        $status = $request->get('status');

        $query = DonHang::with(['khachhang.taikhoan']);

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

        if ($status) {
            $query->where('TrangThaiDonHang', $status);
        }

        $orders = $query->orderBy('DonHangID', 'desc')->limit(50)->get();

        return response()->json(['success' => true, 'data' => $orders]);
    }
}
