<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\DatLich;
use App\Models\LichTiemPhong;
use App\Models\Setting;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use App\Notifications\AppointmentReminderNotification;
use Carbon\Carbon;

class SendAppointmentReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'appointments:send-reminders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Gửi email nhắc nhở lịch hẹn trước 12 giờ';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Đang kiểm tra lịch hẹn cần nhắc nhở...');

        $now = Carbon::now();
        $this->line("═══════════════════════════════════════════════════════════");
        $this->line("Thời gian hiện tại: " . $now->format('d/m/Y H:i:s'));
        $this->line("═══════════════════════════════════════════════════════════");

        // Đọc thời gian nhắc nhở từ settings (hours + minutes)
        // NOTE: Settings might store as float (decimal hours), so use float not int!
        $reminderHours = (float) Setting::get('appointment_reminder_hours', 12);
        $reminderMinutes = (float) Setting::get('appointment_reminder_minutes', 0);

        // Chuyển sang tổng số giờ (decimal)
        $totalReminderHours = $reminderHours + ($reminderMinutes / 60);

        // Logic ĐÚNG: Gửi nhắc nhở TRƯỚC thời gian hẹn X giờ
        // Thời điểm nhắc nhở lý tưởng = ThoiGianHen - totalReminderHours
        // Tìm lịch hẹn có: (ThoiGianHen - totalReminderHours) nằm trong khoảng (now - 3 giờ) đến (now + 3 giờ)
        // Tương đương: ThoiGianHen nằm trong khoảng (now + totalReminderHours - 3) đến (now + totalReminderHours + 3)

        // Tính khoảng thời điểm nhắc nhở lý tưởng: (now - 3) đến (now + 3)
        $idealReminderStart = $now->copy()->subHours(3);
        $idealReminderEnd = $now->copy()->addHours(3);

        // Chuyển đổi thành khoảng thời gian hẹn: ThoiGianHen = idealReminderTime + totalReminderHours
        $appointmentTimeStart = $idealReminderStart->copy()->addHours($totalReminderHours);
        $appointmentTimeEnd = $idealReminderEnd->copy()->addHours($totalReminderHours);

        $this->line("");
        $this->line("📋 LOGIC TÌM LỊCH HẸN:");
        $this->line("  - Thời gian nhắc nhở được cấu hình: {$reminderHours} giờ {$reminderMinutes} phút (≈ " . round($totalReminderHours, 2) . " giờ)");
        $this->line("  - Logic: Gửi nhắc nhở TRƯỚC thời gian hẹn " . round($totalReminderHours, 2) . " giờ");
        $this->line("  - Thời điểm nhắc nhở lý tưởng = ThoiGianHen - " . round($totalReminderHours, 2) . " giờ");
        $this->line("  - Mục tiêu: Gửi nhắc nhở trước " . round($totalReminderHours, 2) . " giờ so với thời gian hẹn, mở rộng khoảng ±3 giờ để đảm bảo không bỏ sót");
        $this->line("  - Khoảng thời điểm nhắc nhở lý tưởng:");
        $this->line("    • Từ: " . $idealReminderStart->format('d/m/Y H:i:s') . " (3 giờ trước)");
        $this->line("    • Đến: " . $idealReminderEnd->format('d/m/Y H:i:s') . " (3 giờ sau)");
        $this->line("  - Khoảng thời gian hẹn tìm kiếm (ThoiGianHen):");
        $this->line("    • Từ: " . $appointmentTimeStart->format('d/m/Y H:i:s') . " (" . round($now->diffInHours($appointmentTimeStart, false), 2) . " giờ từ bây giờ)");
        $this->line("    • Đến: " . $appointmentTimeEnd->format('d/m/Y H:i:s') . " (" . round($now->diffInHours($appointmentTimeEnd, false), 2) . " giờ từ bây giờ)");
        $this->line("  - Điều kiện: TrangThaiLich != 'Đã hủy' và != 'Hoàn thành'");
        $this->line("  - Loại trừ: Lịch tiêm phòng (đã có command riêng reminders:send-vaccination-health)");
        $this->line("  - Chỉ gửi nhắc nhở 1 lần: Kiểm tra cache để tránh gửi trùng");

        // Tìm các lịch hẹn có ThoiGianHen trong khoảng tìm kiếm
        $allAppointments = DatLich::where('TrangThaiLich', '!=', 'Đã hủy')
            ->where('TrangThaiLich', '!=', 'Hoàn thành')
            ->whereNotNull('ThoiGianHen') // Chỉ lịch hẹn có thời gian hẹn
            ->whereBetween('ThoiGianHen', [
                $appointmentTimeStart,
                $appointmentTimeEnd
            ])
            ->with(['thucung', 'khachhang.taikhoan'])
            ->get();

        $this->line("  - Tổng số lịch hẹn trong khoảng thời gian: " . $allAppointments->count());

        // Loại trừ lịch tiêm phòng: Kiểm tra xem có LichTiemPhong được tạo từ DatLich này không
        // Tìm các lịch tiêm phòng có liên quan đến các lịch hẹn trong danh sách
        $appointmentIds = $allAppointments->pluck('DatLichID')->toArray();
        $vaccinationSchedules = LichTiemPhong::where('TrangThai', 'Chưa tiêm')
            ->where(function ($query) use ($appointmentIds) {
                foreach ($appointmentIds as $datLichId) {
                    $query->orWhere('GhiChu', 'like', "%DatLichID: {$datLichId}%");
                }
            })
            ->get();

        $this->line("  - Tổng số lịch tiêm phòng trong khoảng thời gian: " . $vaccinationSchedules->count());

        // Tạo map: DatLichID => true nếu có LichTiemPhong được tạo từ DatLich đó
        $appointmentIdsWithVaccination = [];
        foreach ($vaccinationSchedules as $vax) {
            // Kiểm tra GhiChu có chứa "DatLichID: {id}" không
            if ($vax->GhiChu && preg_match('/DatLichID:\s*(\d+)/', $vax->GhiChu, $matches)) {
                $datLichId = (int)$matches[1];
                $appointmentIdsWithVaccination[$datLichId] = true;
            }
        }

        $excludedCount = 0;
        $excludedIds = [];
        $excludedDetails = [];

        // Lọc lại: Loại bỏ các lịch hẹn có LichTiemPhong được tạo từ chính lịch hẹn đó
        $appointments = $allAppointments->filter(function ($apt) use ($appointmentIdsWithVaccination, &$excludedCount, &$excludedIds, &$excludedDetails) {
            // Kiểm tra xem có LichTiemPhong nào được tạo từ DatLich này không
            if (isset($appointmentIdsWithVaccination[$apt->DatLichID])) {
                $excludedCount++;
                $excludedIds[] = $apt->DatLichID;
                $excludedDetails[] = "Lịch #{$apt->DatLichID} ({$apt->LoaiDatLich}) - Có lịch tiêm phòng được tạo từ lịch hẹn này";
                return false; // Loại bỏ - đây là lịch tiêm phòng
            }

            return true; // Giữ lại - đây là lịch dịch vụ thông thường
        });

        if ($excludedCount > 0) {
            $this->line("  - Đã loại trừ {$excludedCount} lịch tiêm phòng (ID: " . implode(', ', $excludedIds) . ")");
            foreach ($excludedDetails as $detail) {
                $this->line("    • {$detail}");
            }
        }

        $this->line("  - Số lịch dịch vụ sau khi lọc: " . $appointments->count());

        $this->line("");
        $this->line("📊 KẾT QUẢ TÌM KIẾM:");
        $this->line("  - Tìm thấy " . $appointments->count() . " lịch hẹn cần nhắc nhở.");

        if ($appointments->count() > 0) {
            foreach ($appointments as $apt) {
                $createdAt = Carbon::parse($apt->created_at);
                $appointmentTime = Carbon::parse($apt->ThoiGianHen);
                $hoursSinceCreated = $now->diffInHours($createdAt, false);
                $this->line("    • Lịch #{$apt->DatLichID}:");
                $this->line("      - Thời gian đặt lịch: " . $createdAt->format('d/m/Y H:i:s'));
                $this->line("      - Thời gian hẹn: " . $appointmentTime->format('d/m/Y H:i:s'));
                $this->line("      - Đã đặt cách đây: " . round($hoursSinceCreated, 2) . " giờ");
                $this->line("      - Loại dịch vụ: " . ($apt->LoaiDatLich ?? 'N/A'));
                $this->line("      - Trạng thái: " . ($apt->TrangThaiLich ?? 'N/A'));
            }
        } else {
            // Debug: Hiển thị thông tin debug nếu không tìm thấy lịch
            $this->line("  ℹ Không tìm thấy lịch hẹn nào trong khoảng thời gian trên.");

            // Debug: Tìm tất cả lịch hẹn dịch vụ có created_at để xem có lịch nào không
            $futureAppointments = DatLich::where('TrangThaiLich', '!=', 'Đã hủy')
                ->where('TrangThaiLich', '!=', 'Hoàn thành')
                ->whereNotNull('created_at')
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get();

            if ($futureAppointments->count() > 0) {
                $this->line("");
                $this->line("  📋 DEBUG - Các lịch hẹn dịch vụ gần đây (10 lịch gần nhất):");
                foreach ($futureAppointments as $apt) {
                    $createdAt = Carbon::parse($apt->created_at);
                    $appointmentTime = Carbon::parse($apt->ThoiGianHen);
                    $hoursSinceCreated = $now->diffInHours($createdAt, false);
                    // Thời điểm nhắc nhở lý tưởng = ThoiGianHen - totalReminderHours
                    $idealReminderTime = $appointmentTime->copy()->subHours($totalReminderHours);
                    $this->line("    • Lịch #{$apt->DatLichID}:");
                    $this->line("      - Thời gian đặt lịch: " . $createdAt->format('d/m/Y H:i:s'));
                    $this->line("      - Thời gian hẹn: " . $appointmentTime->format('d/m/Y H:i:s'));
                    $this->line("      - Đã đặt cách đây: " . round($hoursSinceCreated, 2) . " giờ");
                    $this->line("      - Thời điểm nhắc nhở lý tưởng: " . $idealReminderTime->format('d/m/Y H:i:s') .
                        " (Còn " . round($now->diffInHours($idealReminderTime, false), 2) . " giờ)");
                    $this->line("      - Loại: " . ($apt->LoaiDatLich ?? 'N/A'));

                    // Kiểm tra xem lịch này có nằm trong khoảng tìm kiếm không
                    if ($appointmentTime->between($appointmentTimeStart, $appointmentTimeEnd)) {
                        $this->line("      - ✓ Nằm trong khoảng tìm kiếm");
                    } else {
                        $this->line("      - ✗ KHÔNG nằm trong khoảng tìm kiếm");
                    }
                }
            }
        }

        $sentCount = 0;
        $errorCount = 0;

        foreach ($appointments as $appointment) {
            try {
                // Kiểm tra xem đã gửi nhắc nhở chưa (dùng cache)
                $cacheKey = 'appointment_reminder_sent:' . $appointment->DatLichID;
                if (Cache::has($cacheKey)) {
                    $this->line("⏭ Đã gửi nhắc nhở cho lịch hẹn #{$appointment->DatLichID} trước đó, bỏ qua.");
                    continue;
                }

                $customerEmail = $appointment->khachhang->taikhoan->Email ?? null;

                // Debug logging
                $this->line("  📧 Debug - Lịch #{$appointment->DatLichID}:");
                $this->line("    - KhachHangID trong DatLich: " . ($appointment->KhachHangID ?? 'NULL'));
                $this->line("    - ThuCungID: " . ($appointment->ThuCungID ?? 'NULL'));
                if ($appointment->khachhang) {
                    $this->line("    - Khách hàng từ relationship: " . ($appointment->khachhang->HoTen ?? 'N/A'));
                    $this->line("    - TaiKhoanID: " . ($appointment->khachhang->TaiKhoanID ?? 'NULL'));
                    if ($appointment->khachhang->taikhoan) {
                        $this->line("    - Email: " . ($appointment->khachhang->taikhoan->Email ?? 'NULL'));
                    } else {
                        $this->line("    - TaiKhoan relationship: NULL");
                    }
                } else {
                    $this->line("    - Khach hang relationship: NULL");
                }

                if ($customerEmail) {
                    try {
                        // Wrap in try-catch to ensure one email failure doesn't stop others
                        Notification::route('mail', $customerEmail)
                            ->notify(new AppointmentReminderNotification($appointment));

                        // Đánh dấu đã gửi nhắc nhở - Cache ít nhất 24 giờ, tối đa 7 ngày
                        $appointmentTime = Carbon::parse($appointment->ThoiGianHen);
                        $hoursUntil = $now->diffInHours($appointmentTime, false);

                        // Cache tối thiểu 24 giờ, tối đa 7 ngày (168 giờ)
                        // Ngay cả khi lịch đã qua, vẫn cache 24h để tránh gửi lại
                        $cacheHours = max(24, min(168, $hoursUntil + 24));
                        Cache::put($cacheKey, true, now()->addHours($cacheHours));

                        $sentCount++;
                        $this->line("✓ Đã gửi email nhắc nhở đến: {$customerEmail} (cache: {$cacheHours}h)");
                    } catch (\Exception $emailError) {
                        $errorCount++;
                        $this->error("✗ SMTP Error cho {$customerEmail}: " . $emailError->getMessage());
                        $this->line("  → Tiếp tục xử lý booking tiếp theo...");
                        // Continue to next booking - don't let one bad email stop all others
                    }
                } else {
                    $this->warn("⚠ Lịch hẹn #{$appointment->DatLichID} không có email khách hàng");
                }
            } catch (\Exception $e) {
                $errorCount++;
                $this->error("✗ Lỗi tổng quát cho lịch hẹn #{$appointment->DatLichID}: " . $e->getMessage());
                $this->line("  → Tiếp tục xử lý booking tiếp theo...");
                // Continue to next booking
            }
        }

        $this->line("");
        $this->info("═══════════════════════════════════════════════════════════");
        $this->info("Hoàn thành! Đã gửi {$sentCount} email, {$errorCount} lỗi.");
        $this->info("═══════════════════════════════════════════════════════════");

        return Command::SUCCESS;
    }
}
