<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DatLich;
use App\Models\ThuCung;
use App\Models\KhachHang;
use App\Models\DichVuSanPham;
use App\Models\LichTiemPhong;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use App\Notifications\AppointmentConfirmationNotification;

class AppointmentController extends Controller
{
    // Hiển thị danh sách lịch hẹn của khách hàng
    public function index()
    {
        $user = auth('sanctum')->user();
        $khachhang = KhachHang::where('TaiKhoanID', $user->TaiKhoanID)->first();
        
        if (!$khachhang) {
            return redirect()->route('home')->with('error', 'Không tìm thấy thông tin khách hàng');
        }
        
        $appointments = DatLich::where('KhachHangID', $khachhang->KhachHangID)
            ->with('thucung')
            ->orderBy('ThoiGianHen', 'desc')
            ->paginate(10);
            
        return view('appointments.index', compact('appointments'));
    }
    
    // Hiển thị form đặt lịch
    public function create()
    {
        $user = auth('sanctum')->user();
        $khachhang = KhachHang::where('TaiKhoanID', $user->TaiKhoanID)->first();
        
        if (!$khachhang) {
            return redirect()->route('home')->with('error', 'Không tìm thấy thông tin khách hàng');
        }
        
        // Lấy danh sách thú cưng của khách hàng
        $pets = ThuCung::where('KhachHangID', $khachhang->KhachHangID)->get();

    // Lấy danh sách các DỊCH VỤ (LoaiHinh = 1) từ bảng dichvu_sanpham để render select
        $services = DichVuSanPham::where('LoaiHinh', 1)->orderBy('Ten')->get();

        // Prepare a lightweight array for the JS autocomplete to avoid heavy Blade mapping in the view
        $serviceList = $services->map(function($s){
            return ['Ten' => $s->Ten, 'GiaBan' => $s->GiaBan];
        })->toArray();

        return view('appointments.create', compact('pets', 'services', 'serviceList'));
    }
    
    // Lưu lịch hẹn mới
    public function store(Request $request)
    {
        $request->validate([
            'ThuCungID' => 'required|exists:thucung,ThuCungID',
            'ThoiGianHen' => [
                'required',
                'date',
                'after:today',
                function ($attribute, $value, $fail) {
                    $dateTime = \Carbon\Carbon::parse($value);
                    $hour = $dateTime->hour;
                    $minute = $dateTime->minute;
                    
                    // Kiểm tra giờ làm việc: 9:00 - 20:30
                    $timeInMinutes = $hour * 60 + $minute;
                    $openTime = 9 * 60; // 9:00
                    $closeTime = 20 * 60 + 30; // 20:30
                    
                    if ($timeInMinutes < $openTime || $timeInMinutes > $closeTime) {
                        $fail('Giờ hẹn phải trong khung giờ làm việc từ 9:00 sáng đến 20:30 tối.');
                    }
                },
            ],
            // Validate against loaidichvu.TenLoai so the select is dynamic
            // Allow values that exist in dichvu_sanpham.Ten (services) OR the literal 'Khác'
            'LoaiDatLich' => [
                'required',
                function ($attribute, $value, $fail) {
                    if ($value === 'Khác') {
                        return; // allow fallback
                    }

                    // Check service names in dichvu_sanpham.Ten
                    $exists = DB::table('dichvu_sanpham')->where('Ten', $value)->exists();
                    if (! $exists) {
                        $fail('Giá trị loại dịch vụ không hợp lệ.');
                    }
                },
            ],
            'GhiChu' => 'nullable|string|max:500'
        ], [
            'ThoiGianHen.after' => 'Thời gian hẹn phải sau ngày hôm nay.',
            'ThoiGianHen.required' => 'Vui lòng chọn thời gian hẹn.',
            'ThuCungID.required' => 'Vui lòng chọn thú cưng.',
            'LoaiDatLich.required' => 'Vui lòng chọn loại dịch vụ.',
        ]);
        
        $user = auth('sanctum')->user();
        $khachhang = KhachHang::where('TaiKhoanID', $user->TaiKhoanID)->first();
        
        // Kiểm tra thú cưng có thuộc về khách hàng này không
        $pet = ThuCung::where('ThuCungID', $request->ThuCungID)
            ->where('KhachHangID', $khachhang->KhachHangID)
            ->first();
            
        if (!$pet) {
            return redirect()->back()->withInput()->with('error', 'Thú cưng không hợp lệ');
        }
        
        // Create appointment
        $datLich = DatLich::create([
            'KhachHangID' => $khachhang->KhachHangID,
            'ThuCungID' => $request->ThuCungID,
            'ThoiGianHen' => $request->ThoiGianHen,
            'TrangThaiLich' => 'Chờ xác nhận',
            'LoaiDatLich' => $request->LoaiDatLich,
            'GhiChu' => $request->GhiChu
        ]);

        // Load relationships for email
        $datLich->load(['thucung', 'khachhang.taikhoan']);

        // Send confirmation email
        try {
            $customerEmail = $datLich->khachhang->taikhoan->Email ?? null;
            if ($customerEmail) {
                Notification::route('mail', $customerEmail)
                    ->notify(new AppointmentConfirmationNotification($datLich));
            }
        } catch (\Exception $e) {
            // Don't block appointment creation if email fails
            Log::error('Failed to send appointment confirmation email: ' . $e->getMessage());
        }

        // If the selected service corresponds to a vaccine, create a vaccination schedule
        try {
            if ($request->LoaiDatLich && $request->LoaiDatLich !== 'Khác') {
                $service = DichVuSanPham::where('Ten', $request->LoaiDatLich)->first();
                if ($service && $service->vacxin) {
                    // Use appointment datetime's date as the planned vaccination date
                    $plannedDate = \Carbon\Carbon::parse($request->ThoiGianHen)->toDateString();

                    LichTiemPhong::create([
                        'ThuCungID' => $request->ThuCungID,
                        'VacXinID' => $service->vacxin->VacXinID,
                        'NgayTiemDuKien' => $plannedDate,
                        'TrangThai' => 'Chưa tiêm',
                        'GhiChu' => 'Tạo tự động từ đặt lịch (DatLichID: ' . ($datLich->DatLichID ?? 'n/a') . ')'
                    ]);
                }
            }
        } catch (\Exception $e) {
            // Don't block appointment creation; log if available
            Log::error('Failed to create vaccination schedule from appointment: ' . $e->getMessage());
        }

        return redirect()->route('appointments.index')->with('success', 'Đặt lịch thành công! Chúng tôi sẽ liên hệ xác nhận sớm nhất.');
    }
    
    // Xem chi tiết lịch hẹn
    public function show($id)
    {
        $user = auth('sanctum')->user();
        $khachhang = KhachHang::where('TaiKhoanID', $user->TaiKhoanID)->first();
        
        $appointment = DatLich::where('DatLichID', $id)
            ->where('KhachHangID', $khachhang->KhachHangID)
            ->with('thucung')
            ->firstOrFail();
            
        return view('appointments.show', compact('appointment'));
    }
    
    // Hủy lịch hẹn
    public function cancel($id)
    {
        $user = auth('sanctum')->user();
        $khachhang = KhachHang::where('TaiKhoanID', $user->TaiKhoanID)->first();
        
        $appointment = DatLich::where('DatLichID', $id)
            ->where('KhachHangID', $khachhang->KhachHangID)
            ->firstOrFail();
            
        // Chỉ cho phép hủy nếu chưa hoàn thành
        if ($appointment->TrangThaiLich === 'Hoàn thành') {
            return redirect()->back()->with('error', 'Không thể hủy lịch hẹn đã hoàn thành');
        }
        
        $appointment->TrangThaiLich = 'Đã hủy';
        $appointment->save();

        // Also mark any vaccination schedule created from this appointment as canceled.
        try {
            // We stored a reference to DatLichID in the GhiChu when creating LichTiemPhong
            // Format: "Tạo tự động từ đặt lịch (DatLichID: {id})"
            $needle = 'DatLichID: ' . $appointment->DatLichID;
            LichTiemPhong::where('GhiChu', 'like', "%{$needle}%")
                ->update(['TrangThai' => 'Đã hủy']);
        } catch (\Exception $e) {
            Log::error('Failed to update related vaccination schedules when canceling appointment ' . $appointment->DatLichID . ': ' . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Đã hủy lịch hẹn thành công');
    }
}
