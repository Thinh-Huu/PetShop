<?php
namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use App\Models\BenhAn;

class HealthCheckReminderNotification extends Notification
{
    use Queueable;

    protected $healthRecord;
    protected $daysBefore;

    /**
     * @param BenhAn $healthRecord
     * @param int $daysBefore Số ngày trước khi kiểm tra
     */
    public function __construct($healthRecord, int $daysBefore = 1)
    {
        $this->healthRecord = $healthRecord;
        $this->daysBefore = $daysBefore;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $record = $this->healthRecord;
        $record->load(['thucung.khachhang.taikhoan']);
        
        $petName = $record->thucung->TenThuCung ?? 'N/A';
        $checkDate = $record->NgayKham ? \Carbon\Carbon::parse($record->NgayKham)->format('d/m/Y') : 'N/A';
        $customerName = $record->thucung->khachhang->HoTen ?? ($record->thucung->khachhang->taikhoan->HoTen ?? 'Khách hàng');

        $subject = 'Nhắc nhở kiểm tra sức khỏe thú cưng - PetShop';
        if ($this->daysBefore > 1) {
            $subject = "Nhắc nhở: Còn {$this->daysBefore} ngày đến lịch kiểm tra sức khỏe - PetShop";
        }

        return (new MailMessage)
            ->subject($subject)
            ->view('emails.health-check-reminder', [
                'record' => $record,
                'petName' => $petName,
                'checkDate' => $checkDate,
                'customerName' => $customerName,
                'daysBefore' => $this->daysBefore,
            ]);
    }
}

