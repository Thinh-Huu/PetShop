<?php

use Illuminate\Support\Facades\DB;

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Get recent bookings
$bookings = \App\Models\DatLich::with(['khachhang.taikhoan', 'thucung'])
    ->where('TrangThaiLich', '!=', 'Đã hủy')
    ->where('TrangThaiLich', '!=', 'Hoàn thành')
    ->orderBy('created_at', 'desc')
    ->limit(5)
    ->get();

echo "=== RECENT BOOKINGS ===\n\n";
foreach ($bookings as $booking) {
    echo "-----------------------------------\n";
    echo "DatLichID: " . $booking->DatLichID . "\n";
    echo "KhachHangID: " . $booking->KhachHangID . "\n";
    echo "ThuCungID: " . $booking->ThuCungID . "\n";
    echo "Created: " . $booking->created_at . "\n";
    echo "ThoiGianHen: " . $booking->ThoiGianHen . "\n";
    echo "TrangThai: " . $booking->TrangThaiLich . "\n";

    if ($booking->khachhang && $booking->khachhang->taikhoan) {
        echo "Email: " . $booking->khachhang->taikhoan->Email . "\n";
        echo "HoTen: " . $booking->khachhang->HoTen . "\n";
    } else {
        echo "Email: KHÔNG TÌM THẤY\n";
    }
    echo "\n";
}
