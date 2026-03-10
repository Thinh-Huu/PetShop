<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SettingsController extends Controller
{
    public function index()
    {
        // Lấy giá trị từ database (dạng float - tổng số giờ)
        // Sử dụng Model Setting để đảm bảo lấy giá trị mới nhất và đúng kiểu
        $appointmentHours = Setting::get('appointment_reminder_hours', 12.0);
        $vaccinationHours = Setting::get('vaccination_reminder_hours', 12.0);
        
        // Chuyển đổi thành giờ và phút để hiển thị
        $settings = [
            'appointment' => Setting::hoursToHoursMinutes($appointmentHours),
            'vaccination' => Setting::hoursToHoursMinutes($vaccinationHours),
        ];
        
        return view('admin.settings.index', compact('settings'));
    }
    
    public function update(Request $request)
    {
        $request->validate([
            'appointment_reminder_hours' => 'required|integer|min:0|max:168',
            'appointment_reminder_minutes' => [
                'required',
                'integer',
                'min:0',
                'max:59',
                function ($attribute, $value, $fail) use ($request) {
                    if ($request->appointment_reminder_hours == 168 && $value > 0) {
                        $fail('Khi giờ = 168, phút phải = 0 (tối đa 168 giờ).');
                    }
                },
            ],
            'vaccination_reminder_hours' => 'required|integer|min:0|max:168',
            'vaccination_reminder_minutes' => [
                'required',
                'integer',
                'min:0',
                'max:59',
                function ($attribute, $value, $fail) use ($request) {
                    if ($request->vaccination_reminder_hours == 168 && $value > 0) {
                        $fail('Khi giờ = 168, phút phải = 0 (tối đa 168 giờ).');
                    }
                },
            ],
        ]);
        
        // Chuyển đổi giờ và phút thành tổng số giờ (float)
        $appointmentTotalHours = Setting::hoursMinutesToHours(
            $request->appointment_reminder_hours,
            $request->appointment_reminder_minutes
        );
        
        $vaccinationTotalHours = Setting::hoursMinutesToHours(
            $request->vaccination_reminder_hours,
            $request->vaccination_reminder_minutes
        );
        
        Setting::set(
            'appointment_reminder_hours', 
            $appointmentTotalHours,
            'float',
            'Thời gian nhắc nhở lịch dịch vụ (giờ trước khi hẹn)'
        );
        
        Setting::set(
            'vaccination_reminder_hours', 
            $vaccinationTotalHours,
            'float',
            'Thời gian nhắc nhở lịch tiêm phòng (giờ trước khi tiêm)'
        );
        
        return redirect()->route('admin.settings.index')
            ->with('success', 'Cài đặt đã được cập nhật thành công!');
    }
    
    public function reset(Request $request)
    {
        // Reset về mặc định: 12 giờ 0 phút (12.0 giờ)
        // Sử dụng Model Setting để đảm bảo cập nhật đúng và nhất quán
        
        Setting::set(
            'appointment_reminder_hours',
            12.0,
            'float',
            'Thời gian nhắc nhở lịch dịch vụ (giờ trước khi hẹn)'
        );
        
        Setting::set(
            'vaccination_reminder_hours',
            12.0,
            'float',
            'Thời gian nhắc nhở lịch tiêm phòng (giờ trước khi tiêm)'
        );
        
        // Verify update thành công
        $appointmentValue = Setting::get('appointment_reminder_hours', 12.0);
        $vaccinationValue = Setting::get('vaccination_reminder_hours', 12.0);
        
        // Log để debug (có thể xóa sau)
        Log::info('Settings reset', [
            'appointment_value' => $appointmentValue,
            'vaccination_value' => $vaccinationValue
        ]);
        
        // Clear old input để form load giá trị mới từ database
        $request->session()->forget('_old_input');
        
        return redirect()->route('admin.settings.index')
            ->with('success', 'Đã cài lại mặc định thành công! (12 giờ 0 phút)');
    }
}
