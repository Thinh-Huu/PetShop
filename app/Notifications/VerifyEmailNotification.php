<?php
namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class VerifyEmailNotification extends Notification
{
    use Queueable;

    protected $user;
    public function __construct($user){
        $this->user = $user;
    }

    public function via($notifiable){
        return ['mail'];
    }

    public function toMail($notifiable){
        $verifyUrl = url('/api/auth/verify/'.$this->user->TaiKhoanID.'/'.sha1($this->user->Email));
        return (new \Illuminate\Notifications\Messages\MailMessage)
            ->subject('Xác thực email - PetShop')
            ->line('Cám ơn bạn đã đăng ký.')
            ->action('Xác thực email', $verifyUrl)
            ->line('Nếu bạn không đăng ký, bỏ qua email này.');
    }
}