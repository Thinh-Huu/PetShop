<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DatLich;
use App\Models\KhachHang;
use App\Models\DonHang;
use App\Models\DichVuSanPham;
use App\Models\LichTiemPhong;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use App\Notifications\AppointmentConfirmationNotification;

class BookingController extends Controller
{
    // Tạo booking (legacy - cần DonHangID nhưng schema không có field này)
    // Note: Schema datlich không có DonHangID, chỉ có DV_SPID
    public function book(Request $req)
    {
        $req->validate([
            'DV_SPID' => 'required',
            'ThoiGianHen' => 'required|date',
            'LoaiDatLich' => 'required'
        ]);

        $user = $req->user();
        $kh = KhachHang::where('TaiKhoanID', $user->TaiKhoanID)->first();

        $dat = DatLich::create([
            'KhachHangID' => $kh->KhachHangID,
            'ThuCungID' => $req->ThuCungID ?? null,
            'DV_SPID' => $req->DV_SPID,
            'ThoiGianHen' => $req->ThoiGianHen,
            'TrangThaiLich' => 'Chờ xác nhận',
            'LoaiDatLich' => $req->LoaiDatLich,
            'GhiChu' => $req->GhiChu
        ]);

        // gửi thông báo (email) hẹn
        $taikhoan = $kh->taikhoan ?? null;
        if ($taikhoan) {
            Mail::raw("Bạn đã đặt lịch vào {$dat->ThoiGianHen}", function ($m) use ($taikhoan) {
                $m->to($taikhoan->Email)->subject("Xác nhận đặt lịch - PetShop");
            });
        }

        return response()->json(['message' => 'Đặt lịch thành công', 'datlich' => $dat], 201);
    }

    // Lấy lịch của khách hàng
    public function myBookings(Request $req)
    {
        $user = $req->user();
        $kh = KhachHang::where('TaiKhoanID', $user->TaiKhoanID)->first();
        $list = DatLich::where('KhachHangID', $kh->KhachHangID)
            ->with(['thucung', 'dichvu.loaidichvu'])
            ->orderBy('ThoiGianHen', 'desc')
            ->get();
        return response()->json($list);
    }

    // Lấy chi tiết lịch hẹn
    public function show(Request $req, $id)
    {
        $user = $req->user();
        $kh = KhachHang::where('TaiKhoanID', $user->TaiKhoanID)->first();

        $booking = DatLich::where('DatLichID', $id)
            ->where('KhachHangID', $kh->KhachHangID)
            ->with(['thucung', 'dichvu.loaidichvu'])
            ->first();

        if (!$booking) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy lịch hẹn'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $booking
        ]);
    }

    // Hủy lịch hẹn
    public function cancel(Request $req, $id)
    {
        $user = $req->user();
        $kh = KhachHang::where('TaiKhoanID', $user->TaiKhoanID)->first();

        $booking = DatLich::where('DatLichID', $id)
            ->where('KhachHangID', $kh->KhachHangID)
            ->first();

        if (!$booking) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy lịch hẹn'
            ], 404);
        }

        // Chỉ cho phép hủy nếu chưa hoàn thành
        if ($booking->TrangThaiLich === 'Hoàn thành') {
            return response()->json([
                'success' => false,
                'message' => 'Không thể hủy lịch hẹn đã hoàn thành'
            ], 400);
        }

        $booking->TrangThaiLich = 'Đã hủy';
        $booking->save();

        return response()->json([
            'success' => true,
            'message' => 'Đã hủy lịch hẹn thành công',
            'data' => $booking->load(['thucung', 'dichvu.loaidichvu'])
        ]);
    }

    // Đặt lịch trực tiếp (không cần đơn hàng)
    public function createDirectBooking(Request $req)
    {
        $req->validate([
            'DV_SPID' => 'required|exists:dichvu_sanpham,DV_SPID',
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
            'LoaiDatLich' => [
                'required',
                function ($attribute, $value, $fail) {
                    if ($value === 'Khác') {
                        return; // allow fallback
                    }

                    // Check service names in dichvu_sanpham.Ten
                    $exists = \Illuminate\Support\Facades\DB::table('dichvu_sanpham')->where('Ten', $value)->exists();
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

        $user = $req->user();
        $kh = KhachHang::where('TaiKhoanID', $user->TaiKhoanID)->first();

        if (!$kh) {
            return response()->json([
                'success' => false,
                'message' => 'Khong tim thay thong tin khach hang'
            ], 404);
        }

        // Verify pet belongs to customer
        $pet = \App\Models\ThuCung::where('ThuCungID', $req->ThuCungID)
            ->where('KhachHangID', $kh->KhachHangID)
            ->first();

        if (!$pet) {
            return response()->json([
                'success' => false,
                'message' => 'Thú cưng không hợp lệ'
            ], 400);
        }

        $booking = DatLich::create([
            'KhachHangID' => $kh->KhachHangID,
            'ThuCungID' => $req->ThuCungID,
            'DV_SPID' => $req->DV_SPID,
            'ThoiGianHen' => $req->ThoiGianHen,
            'TrangThaiLich' => 'Chờ xác nhận',
            'LoaiDatLich' => $req->LoaiDatLich,
            'GhiChu' => $req->GhiChu
        ]);

        // If the selected service corresponds to a vaccine, create a vaccination schedule
        try {
            if ($req->LoaiDatLich && $req->LoaiDatLich !== 'Khác') {
                $service = DichVuSanPham::where('Ten', $req->LoaiDatLich)->first();
                if ($service && $service->vacxin) {
                    // Use appointment datetime's date as the planned vaccination date
                    $plannedDate = \Carbon\Carbon::parse($req->ThoiGianHen)->toDateString();

                    LichTiemPhong::create([
                        'ThuCungID' => $req->ThuCungID,
                        'VacXinID' => $service->vacxin->VacXinID,
                        'NgayTiemDuKien' => $plannedDate,
                        'TrangThai' => 'Chưa tiêm',
                        'GhiChu' => 'Tạo tự động từ đặt lịch (DatLichID: ' . ($booking->DatLichID ?? 'n/a') . ')'
                    ]);
                }
            }
        } catch (\Exception $e) {
            // Don't block appointment creation; log if available
            Log::error('Failed to create vaccination schedule from appointment: ' . $e->getMessage());
        }

        // Load relationships for email
        $booking->load(['dichvu.loaidichvu', 'thucung', 'khachhang.taikhoan']);

        // Send confirmation email using notification
        try {
            $customerEmail = $booking->khachhang->taikhoan->Email ?? null;
            if ($customerEmail) {
                Notification::route('mail', $customerEmail)
                    ->notify(new AppointmentConfirmationNotification($booking));
            }
        } catch (\Exception $e) {
            // Don't block appointment creation if email fails
            Log::error('Failed to send appointment confirmation email: ' . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => 'Đặt lịch thành công',
            'data' => $booking
        ], 201);
    }
}
