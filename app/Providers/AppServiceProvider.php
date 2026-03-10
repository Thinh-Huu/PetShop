<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Tự động chạy scheduler khi có request (với rate limiting)
        // Chỉ chạy scheduler mỗi phút một lần để tránh quá tải
        $this->app->booted(function () {
            $lastRunKey = 'scheduler_last_run';
            $lastRun = Cache::get($lastRunKey);
            $now = Carbon::now();
            
            // Chỉ chạy scheduler nếu chưa chạy trong 1 phút qua
            if (!$lastRun || $now->diffInMinutes($lastRun) >= 1) {
                try {
                    // Chạy scheduler trong background để không block request
                    // Sử dụng exec để chạy non-blocking trên Windows
                    if (PHP_OS_FAMILY === 'Windows') {
                        $command = 'php ' . base_path('artisan') . ' schedule:run';
                        $command .= ' > NUL 2>&1';
                        pclose(popen("start /B " . $command, "r"));
                    } else {
                        $command = 'php ' . base_path('artisan') . ' schedule:run';
                        $command .= ' > /dev/null 2>&1 &';
                        exec($command);
                    }
                    
                    // Lưu thời gian chạy cuối cùng
                    Cache::put($lastRunKey, $now, now()->addMinutes(2));
                    
                    Log::info('Scheduler auto-triggered', [
                        'time' => $now->toDateTimeString()
                    ]);
                } catch (\Exception $e) {
                    Log::error('Failed to auto-trigger scheduler', [
                        'error' => $e->getMessage()
                    ]);
                }
            }
        });
    }
}
