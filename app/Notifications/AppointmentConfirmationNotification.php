<?php
namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use App\Models\DatLich;

class AppointmentConfirmationNotification extends Notification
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
        $note = $appointment->GhiChu ?? 'Không có';
        $customerName = $appointment->khachhang->HoTen ?? ($appointment->khachhang->taikhoan->HoTen ?? 'Khách hàng');
        $customerPhone = $appointment->khachhang->taikhoan->SoDienThoai ?? 'N/A';

        return (new MailMessage)
            ->subject('Xác nhận đặt lịch thành công - PetShop')
            ->view('emails.appointment-confirmation', [
                'appointment' => $appointment,
                'petName' => $petName,
                'serviceType' => $serviceType,
                'appointmentTime' => $appointmentTime,
                'note' => $note,
                'customerName' => $customerName,
                'customerPhone' => $customerPhone,
            ]);
    }
}

