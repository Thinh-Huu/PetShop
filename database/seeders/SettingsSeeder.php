<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Setting::set(
            'appointment_reminder_hours',
            12,
            'float',
            'Thời gian nhắc nhở lịch dịch vụ (giờ trước khi hẹn)'
        );
        
        Setting::set(
            'vaccination_reminder_hours',
            12,
            'float',
            'Thời gian nhắc nhở lịch tiêm phòng (giờ trước khi tiêm)'
        );
    }
}
