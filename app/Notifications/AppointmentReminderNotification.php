<?php
namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use App\Models\DatLich;

class AppointmentReminderNotification extends Notification
{
    use Queueable;

    protected $appointment;

    /**
     * @param DatLich $appointment
     */
    public function __construct(DatLich $appointment)
    {
        $this->appointment = $appointment;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $appointment = $this->appointment;
        $appointment->load(['thucung', 'khachhang.taikhoan']);
        
        $petName = $appointment->thucung->TenThuCung ?? 'N/A';
        $serviceType = $appointment->LoaiDatLich ?? 'N/A';
        $appointmentTime = \Carbon\Carbon::parse($appointment->ThoiGianHen)->format('d/m/Y H:i');
        $customerName = $appointment->khachhang->HoTen ?? ($appointment->khachhang->taikhoan->HoTen ?? 'Khách hàng');

        return (new MailMessage)
            ->subject('Nhắc nhở lịch hẹn - PetShop')
            ->view('emails.appointment-reminder', [
                'appointment' => $appointment,
                'petName' => $petName,
                'serviceType' => $serviceType,
                'appointmentTime' => $appointmentTime,
                'customerName' => $customerName,
            ]);
    }
}

