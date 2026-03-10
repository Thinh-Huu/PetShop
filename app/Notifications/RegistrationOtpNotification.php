<?php
namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class RegistrationOtpNotification extends Notification
{
    use Queueable;

    protected $code;
    protected $type;

    /**
     * @param string $code
     * @param string $type 'registration'|'change_password'
     */
    public function __construct(string $code, string $type = 'registration')
    {
        $this->code = $code;
        $this->type = $type;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $subject = 'Mã xác thực đăng ký - PetShop';
        $intro = 'Bạn (hoặc ai đó) vừa yêu cầu tạo tài khoản trên PetShop. Vui lòng nhập mã xác thực dưới đây để hoàn tất đăng ký:';

        if ($this->type === 'change_password') {
            $subject = 'Mã xác thực đổi mật khẩu - PetShop';
            $intro = 'Bạn (hoặc ai đó) vừa yêu cầu đổi mật khẩu tài khoản PetShop. Vui lòng nhập mã xác thực dưới đây để hoàn tất việc đổi mật khẩu:';
        } elseif ($this->type === 'forgot_password') {
            $subject = 'Mã xác thực đặt lại mật khẩu - PetShop';
            $intro = 'Bạn (hoặc ai đó) vừa yêu cầu đặt lại mật khẩu tài khoản PetShop. Vui lòng nhập mã xác thực dưới đây để hoàn tất việc đặt lại mật khẩu:';
        }

        return (new MailMessage)
            ->subject($subject)
            ->view('emails.otp', [
                'subject' => $subject,
                'intro' => $intro,
                'code' => $this->code
            ]);
    }

    public function setType(string $type)
    {
        $this->type = $type;
        return $this;
    }
}
