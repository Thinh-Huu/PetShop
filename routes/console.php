<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Gửi email nhắc nhở lịch hẹn trước 12 giờ - chạy mỗi 1 phút để test
Schedule::command('appointments:send-reminders')
    ->everyMinute()
    ->withoutOverlapping()
    ->runInBackground();

// Gửi email nhắc nhở lịch tiêm phòng và kiểm tra sức khỏe - chạy mỗi 1 phút để test
Schedule::command('reminders:send-vaccination-health')
    ->everyMinute()
    ->withoutOverlapping()
    ->runInBackground();
