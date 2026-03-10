<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\LichTiemPhong;
use App\Models\LichTaiKham;
use App\Models\Setting;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Cache;
use App\Notifications\VaccinationReminderNotification;
use App\Notifications\HealthCheckReminderNotification;
use Carbon\Carbon;

class SendVaccinationReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'reminders:send-vaccination-health';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Gửi email nhắc nhở lịch tiêm phòng và kiểm tra sức khỏe';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Đang kiểm tra lịch tiêm phòng và kiểm tra sức khỏe cần nhắc nhở...');

        $now = Carbon::now();
        $this->line("═══════════════════════════════════════════════════════════");
        $this->line("Thời gian hiện tại: " . $now->format('d/m/Y H:i:s'));
        $this->line("═══════════════════════════════════════════════════════════");

        $vaccinationSent = 0;
        $vaccinationErrors = 0;
        $healthSent = 0;
        $healthErrors = 0;

        // Đọc thời gian nhắc nhở từ settings (hours + minutes)
        $reminderHours = (float) Setting::get('vaccination_reminder_hours', 12);
        $reminderMinutes = (float) Setting::get('vaccination_reminder_minutes', 0);

        // Chuyển sang tổng số giờ (decimal)
        $totalReminderHours = $reminderHours + ($reminderMinutes / 60);

        // Tính NGÀY cần tìm: ngày có lịch tiêm sẽ diễn ra SAU X giờ nữa
        $targetDateTime = $now->copy()->addHours($totalReminderHours);
        $targetDate = $targetDateTime->toDateString();

        $this->line("");
        $this->line("📅 LỊCH TIÊM PHÒNG:");
        $this->line("  - Thời gian nhắc nhở được cấu hình: {$reminderHours} giờ {$reminderMinutes} phút (≈ " . round($totalReminderHours, 2) . " giờ)");
        $this->line("  - Tìm lịch tiêm vào NGÀY: " . $targetDateTime->format('d/m/Y'));
        $this->line("  - Logic: Gửi nhắc nhở trước ≈" . round($totalReminderHours, 2) . " giờ so với ngày tiêm dự kiến");
        $this->line("  - Điều kiện: TrangThai = 'Chưa tiêm'");
        $this->line("  - Chỉ gửi nhắc nhở 1 lần: Kiểm tra cache để tránh gửi trùng");

        // Tìm lịch tiêm phòng có NgayTiemDuKien trùng với target date (bất kỳ giờ nào trong ngày)
        $startOfDay = Carbon::parse($targetDate)->startOfDay();
        $endOfDay = Carbon::parse($targetDate)->endOfDay();

        $vaccinations = LichTiemPhong::where('TrangThai', 'Chưa tiêm')
            ->whereBetween('NgayTiemDuKien', [
                $startOfDay->toDateTimeString(),
                $endOfDay->toDateTimeString()
            ])
            ->with(['thucung.khachhang.taikhoan', 'vacxin.dichvu'])
            ->get();

        $this->line("  - Tìm thấy " . $vaccinations->count() . " lịch tiêm phòng cần nhắc nhở.");

        if ($vaccinations->count() > 0) {
            foreach ($vaccinations as $v) {
                $this->line("    • Lịch #{$v->LichTiemID}: Thú cưng ID {$v->ThuCungID}, Ngày tiêm: " .
                    ($v->NgayTiemDuKien ? Carbon::parse($v->NgayTiemDuKien)->format('d/m/Y') : 'N/A'));
            }
        }

        foreach ($vaccinations as $schedule) {
            try {
                // Kiểm tra xem đã gửi nhắc nhở chưa (dùng cache)
                $cacheKey = 'vaccination_reminder_sent:' . $schedule->LichTiemID;
                if (Cache::has($cacheKey)) {
                    $this->line("⏭ Đã gửi nhắc nhở cho lịch tiêm #{$schedule->LichTiemID} trước đó, bỏ qua.");
                    continue;
                }

                $customerEmail = $schedule->thucung->khachhang->taikhoan->Email ?? null;

                if ($customerEmail) {
                    Notification::route('mail', $customerEmail)
                        ->notify(new VaccinationReminderNotification($schedule, 1));

                    // Đánh dấu đã gửi nhắc nhở - Cache ít nhất 24 giờ, tối đa 7 ngày
                    $vaccinationTime = Carbon::parse($schedule->NgayTiemDuKien)->startOfDay();
                    $hoursUntil = $now->diffInHours($vaccinationTime, false);

                    // Cache tối thiểu 24 giờ, tối đa 7 ngày
                    $cacheHours = max(24, min(168, $hoursUntil + 24));
                    Cache::put($cacheKey, true, now()->addHours($cacheHours));

                    $vaccinationSent++;
                    $this->line("✓ Đã gửi email nhắc nhở tiêm phòng cho lịch #{$schedule->LichTiemID} (cache: {$cacheHours}h)");
                } else {
                    $this->warn("⚠ Lịch tiêm #{$schedule->LichTiemID} không có email khách hàng");
                }
            } catch (\Exception $e) {
                $vaccinationErrors++;
                $this->error("✗ Lỗi khi gửi email cho lịch tiêm #{$schedule->LichTiemID}: " . $e->getMessage());
            }
        }

        // Sử dụng cùng thời gian nhắc nhở cho lịch kiểm tra sức khỏe
        $healthCheckTime = $now->copy()->addHours($totalReminderHours);

        $this->line("");
        $this->line("🏥 LỊCH TÁI KHÁM:");
        $this->line("  - Thời gian nhắc nhở được cấu hình: {$reminderHours} giờ {$reminderMinutes} phút (≈ " . round($totalReminderHours, 2) . " giờ)");
        $this->line("  - Tìm lịch tái khám vào ngày: " . $healthCheckTime->format('d/m/Y H:i'));
        $this->line("  - Điều kiện: TrangThai = 'Chưa khám'");
        $this->line("  - Chỉ gửi nhắc nhở 1 lần: Kiểm tra cache để tránh gửi trùng");

        // Tìm lịch tái khám trong khoảng ±3 giờ so với thời gian nhắc nhở
        $healthCheckTimeStart = $healthCheckTime->copy()->subHours(3);
        $healthCheckTimeEnd = $healthCheckTime->copy()->addHours(3);

        $checkupSchedules = LichTaiKham::where('TrangThai', 'Chưa khám')
            ->whereBetween('NgayHen', [
                $healthCheckTimeStart->toDateTimeString(),
                $healthCheckTimeEnd->toDateTimeString()
            ])
            ->with(['benhan.thucung.khachhang.taikhoan'])
            ->get();

        $this->line("  - Tìm thấy " . $checkupSchedules->count() . " lịch tái khám cần nhắc nhở.");

        if ($checkupSchedules->count() > 0) {
            foreach ($checkupSchedules as $c) {
                $this->line("    • Lịch #{$c->LichTaiKhamID}: Bệnh án ID {$c->BenhAnID}, Ngày hẹn: " .
                    ($c->NgayHen ? Carbon::parse($c->NgayHen)->format('d/m/Y') : 'N/A'));
            }
        }

        foreach ($checkupSchedules as $checkup) {
            try {
                // Kiểm tra xem đã gửi nhắc nhở chưa (dùng cache)
                $cacheKey = 'health_check_reminder_sent:' . $checkup->LichTaiKhamID;
                if (Cache::has($cacheKey)) {
                    $this->line("⏭ Đã gửi nhắc nhở cho lịch tái khám #{$checkup->LichTaiKhamID} trước đó, bỏ qua.");
                    continue;
                }

                $record = $checkup->benhan;
                if (!$record) continue;

                $customerEmail = $record->thucung->khachhang->taikhoan->Email ?? null;

                if ($customerEmail) {
                    // Tạo một object tạm để gửi notification với ngày tái khám
                    $tempRecord = clone $record;
                    $tempRecord->NgayKham = $checkup->NgayHen;

                    Notification::route('mail', $customerEmail)
                        ->notify(new HealthCheckReminderNotification($tempRecord, 1));

                    // Đánh dấu đã gửi nhắc nhở - Cache ít nhất 24 giờ, tối đa 7 ngày
                    $checkupTime = Carbon::parse($checkup->NgayHen);
                    $hoursUntil = $now->diffInHours($checkupTime, false);

                    // Cache tối thiểu 24 giờ, tối đa 7 ngày
                    $cacheHours = max(24, min(168, $hoursUntil + 24));
                    Cache::put($cacheKey, true, now()->addHours($cacheHours));

                    $healthSent++;
                    $this->line("✓ Đã gửi email nhắc nhở kiểm tra sức khỏe cho lịch tái khám #{$checkup->LichTaiKhamID} (cache: {$cacheHours}h)");
                } else {
                    $this->warn("⚠ Lịch tái khám #{$checkup->LichTaiKhamID} không có email khách hàng");
                }
            } catch (\Exception $e) {
                $healthErrors++;
                $this->error("✗ Lỗi khi gửi email cho lịch tái khám #{$checkup->LichTaiKhamID}: " . $e->getMessage());
            }
        }

        $this->line("");
        $this->info("═══════════════════════════════════════════════════════════");
        $this->info("Hoàn thành!");
        $this->info("  - Tiêm phòng: {$vaccinationSent} email đã gửi, {$vaccinationErrors} lỗi");
        $this->info("  - Kiểm tra sức khỏe: {$healthSent} email đã gửi, {$healthErrors} lỗi");
        $this->info("═══════════════════════════════════════════════════════════");

        return Command::SUCCESS;
    }
}
