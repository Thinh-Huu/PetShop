<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DatLich;
use App\Models\KhachHang;
use App\Models\ThuCung;

class AppointmentController extends Controller
{
    // Danh sách tất cả lịch hẹn
    public function index(Request $request)
    {
        $query = DatLich::with(['khachhang.taikhoan', 'thucung']);
        
        // Lọc theo trạng thái
        if ($request->has('status') && $request->status != '') {
            $query->where('TrangThaiLich', $request->status);
        }
        
        // Lọc theo loại đặt lịch
        if ($request->has('type') && $request->type != '') {
            $query->where('LoaiDatLich', $request->type);
        }
        
        // Tìm kiếm theo tên khách hàng
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->whereHas('khachhang', function($q) use ($search) {
                $q->where('HoTen', 'like', '%' . $search . '%');
            });
        }
        
        $appointments = $query->orderBy('ThoiGianHen', 'desc')->paginate(20);
        
        return view('admin.appointments.index', compact('appointments'));
    }
    
    // Xem chi tiết lịch hẹn
    public function show($id)
    {
        $appointment = DatLich::with(['khachhang.taikhoan', 'thucung.giongloai'])
            ->findOrFail($id);
            
        return view('admin.appointments.show', compact('appointment'));
    }
    
    // Cập nhật trạng thái lịch hẹn
    public function update(Request $request, $id)
    {
        $request->validate([
            'TrangThaiLich' => 'required|in:Chờ xác nhận,Đã xác nhận,Hoàn thành,Đã hủy'
        ]);
        
        $appointment = DatLich::findOrFail($id);
        $appointment->TrangThaiLich = $request->TrangThaiLich;
        $appointment->save();
        
        return redirect()->back()->with('success', 'Cập nhật trạng thái thành công');
    }
    
    // Xóa lịch hẹn
    public function destroy($id)
    {
        $appointment = DatLich::findOrFail($id);
        $appointment->delete();
        
        return redirect()->route('admin.appointments.index')->with('success', 'Xóa lịch hẹn thành công');
    }
}
