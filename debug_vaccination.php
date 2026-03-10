<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Get vaccination schedules
$vaccinations = \App\Models\LichTiemPhong::with(['thucung.khachhang.taikhoan', 'vacxin.dichvu'])
    ->where('TrangThai', 'Chưa tiêm')
    ->orderBy('NgayTiemDuKien', 'desc')
    ->limit(5)
    ->get();

$now = \Carbon\Carbon::now();
$reminderHours = (float) \App\Models\Setting::get('vaccination_reminder_hours', 12);
$reminderMinutes = (float) \App\Models\Setting::get('vaccination_reminder_minutes', 0);
$totalReminderHours = $reminderHours + ($reminderMinutes / 60);

echo "=== DEBUG LỊCH TIÊM PHÒNG ===\n";
echo "Thời gian hiện tại: " . $now->format('d/m/Y H:i:s') . "\n";
echo "Reminder setting: {$reminderHours}h {$reminderMinutes}m = " . round($totalReminderHours, 2) . " giờ\n";
echo "Tìm lịch tiêm từ: " . $now->copy()->addHours($totalReminderHours)->subHours(3)->format('d/m/Y H:i:s') . "\n";
echo "            đến: " . $now->copy()->addHours($totalReminderHours)->addHours(3)->format('d/m/Y H:i:s') . "\n\n";

echo "=== LỊCH TIÊM PHÒNG GẦN NHẤT ===\n\n";
foreach ($vaccinations as $v) {
    echo "-----------------------------------\n";
    echo "LichTiemID: " . $v->LichTiemID . "\n";
    echo "ThuCungID: " . $v->ThuCungID . "\n";
    echo "NgayTiemDuKien: " . ($v->NgayTiemDuKien ?? 'NULL') . "\n";
    echo "TrangThai: " . $v->TrangThai . "\n";

    if ($v->NgayTiemDuKien) {
        $vacDate = \Carbon\Carbon::parse($v->NgayTiemDuKien);
        $hoursUntil = $now->diffInHours($vacDate, false);
        echo "Còn: " . round($hoursUntil, 2) . " giờ\n";
        echo "Reminder ideal time: " . $vacDate->copy()->subHours($totalReminderHours)->format('d/m/Y H:i:s') . "\n";
    }

    if ($v->thucung && $v->thucung->khachhang && $v->thucung->khachhang->taikhoan) {
        echo "Email: " . $v->thucung->khachhang->taikhoan->Email . "\n";
        echo "Khách hàng: " . $v->thucung->khachhang->HoTen . "\n";
    } else {
        echo "Email: KHÔNG TÌM THẤY\n";
    }

    if ($v->vacxin && $v->vacxin->dichvu) {
        echo "Vaccine: " . $v->vacxin->dichvu->Ten . "\n";
    }

    echo "\n";
}

if ($vaccinations->count() == 0) {
    echo "Không có lịch tiêm phòng nào với TrangThai = 'Chưa tiêm'\n";
}
