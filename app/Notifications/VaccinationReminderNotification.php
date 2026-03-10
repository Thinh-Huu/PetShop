<?php
namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use App\Models\LichTiemPhong;

class VaccinationReminderNotification extends Notification
{
    use Queueable;

    protected $schedule;
    protected $daysBefore;

    /**
     * @param LichTiemPhong $schedule
     * @param int $daysBefore Số ngày trước khi tiêm
     */
    public function __construct(LichTiemPhong $schedule, int $daysBefore = 1)
    {
        $this->schedule = $schedule;
        $this->daysBefore = $daysBefore;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $schedule = $this->schedule;
        $schedule->load(['thucung.khachhang.taikhoan', 'vacxin.dichvu']);
        
        $petName = $schedule->thucung->TenThuCung ?? 'N/A';
        $vaccineName = $schedule->vacxin->dichvu->Ten ?? 'N/A';
        $plannedDate = $schedule->NgayTiemDuKien ? \Carbon\Carbon::parse($schedule->NgayTiemDuKien)->format('d/m/Y') : 'N/A';
        $customerName = $schedule->thucung->khachhang->HoTen ?? ($schedule->thucung->khachhang->taikhoan->HoTen ?? 'Khách hàng');

        $subject = 'Nhắc nhở lịch tiêm phòng - PetShop';
        if ($this->daysBefore > 1) {
            $subject = "Nhắc nhở: Còn {$this->daysBefore} ngày đến lịch tiêm phòng - PetShop";
        }

        return (new MailMessage)
            ->subject($subject)
            ->view('emails.vaccination-reminder', [
                'schedule' => $schedule,
                'petName' => $petName,
                'vaccineName' => $vaccineName,
                'plannedDate' => $plannedDate,
                'customerName' => $customerName,
                'daysBefore' => $this->daysBefore,
            ]);
    }
}

