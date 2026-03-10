# Hướng dẫn cài đặt và cấu hình hệ thống

## Mục lục
1. [Cấu hình SMTP cho gửi email](#1-cấu-hình-smtp-cho-gửi-email)
2. [Cấu hình Scheduler tự động](#2-cấu-hình-scheduler-tự-động)
3. [Troubleshooting](#3-troubleshooting)

---

## 1. Cấu hình SMTP cho gửi email

### 1.1. Cấu hình file .env

Thêm hoặc cập nhật các dòng sau vào file `.env`:

```env
# Mail Configuration
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="Pet Shop"

# Contact Email (email nhận tin nhắn liên hệ)
CONTACT_EMAIL=info@petshop.com

# Scheduler Token (tùy chọn - cho route thủ công)
SCHEDULE_SECRET_TOKEN=your-secret-token-here-change-this
```

### 1.2. Cấu hình cho Gmail

#### Bước 1: Bật xác thực 2 bước
1. Đăng nhập vào tài khoản Google
2. Truy cập: https://myaccount.google.com/security
3. Tìm và bật "2-Step Verification"

#### Bước 2: Tạo App Password
1. Sau khi bật 2-Step Verification, truy cập: https://myaccount.google.com/apppasswords
2. Chọn "Select app" → chọn "Mail"
3. Chọn "Select device" → chọn "Other" → nhập "Pet Shop"
4. Click "Generate"
5. Copy mật khẩu 16 ký tự được tạo ra
6. Paste vào `MAIL_PASSWORD` trong file `.env`

#### Ví dụ cấu hình Gmail:
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=petshop.demo@gmail.com
MAIL_PASSWORD=abcdefghijklmnop
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=petshop.demo@gmail.com
MAIL_FROM_NAME="Pet Shop"

CONTACT_EMAIL=admin@petshop.com
```

### 1.3. Cấu hình cho các dịch vụ SMTP khác

#### Mailtrap (Testing)
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your-mailtrap-username
MAIL_PASSWORD=your-mailtrap-password
MAIL_ENCRYPTION=tls
```

#### SendGrid
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.sendgrid.net
MAIL_PORT=587
MAIL_USERNAME=apikey
MAIL_PASSWORD=your-sendgrid-api-key
MAIL_ENCRYPTION=tls
```

#### Mailgun
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailgun.org
MAIL_PORT=587
MAIL_USERNAME=your-mailgun-username
MAIL_PASSWORD=your-mailgun-password
MAIL_ENCRYPTION=tls
```

### 1.4. Test gửi email

Chạy migration để tạo bảng lưu tin nhắn:
```bash
php artisan migrate
```

Test gửi email bằng tinker:
```bash
php artisan tinker
```

Trong tinker console, chạy:
```php
Mail::raw('Test email from Pet Shop', function ($message) {
    $message->to('test@example.com')
            ->subject('Test Email');
});
```

Nếu không có lỗi, cấu hình đã thành công!

### 1.5. Cấu hình Queue (Optional - Recommended cho production)

File `.env`:
```env
QUEUE_CONNECTION=database
```

Update `ContactController.php`:
```php
Mail::to($adminEmail)->queue(new ContactFormMail($contact));
```

Chạy queue worker:
```bash
php artisan queue:work
```

### 1.6. Bảo mật

- ❌ KHÔNG commit file `.env` lên Git
- ✅ Sử dụng App Password thay vì mật khẩu thật
- ✅ Định kỳ thay đổi App Password
- ✅ Giới hạn quyền truy cập vào file `.env`

---

## 2. Cấu hình Scheduler tự động

### 2.1. Tự động chạy Scheduler (Không cần phần mềm bên ngoài)

Hệ thống đã được cấu hình để **tự động chạy scheduler** khi có request đến web. Scheduler sẽ tự động chạy mỗi phút một lần (với rate limiting để tránh quá tải).

#### Cách hoạt động:

1. **Tự động qua AppServiceProvider**: 
   - Mỗi khi có request đến web, hệ thống sẽ kiểm tra xem scheduler đã chạy trong 1 phút qua chưa
   - Nếu chưa, scheduler sẽ được chạy tự động trong background
   - Không cần cấu hình gì thêm, chỉ cần web chạy là được

2. **Route thủ công** (tùy chọn):
   - URL: `http://your-domain.com/schedule/run?token=your-secret-token`
   - Có thể gọi từ external cron service (như cron-job.org, EasyCron, etc.)
   - Token bảo mật được cấu hình trong `.env`: `SCHEDULE_SECRET_TOKEN`

### 2.2. Các Scheduled Tasks

1. **Gửi email nhắc nhở lịch hẹn dịch vụ** (`appointments:send-reminders`)
   - Chạy: Mỗi 5 phút
   - Gửi email nhắc nhở trước 12 giờ cho các lịch hẹn dịch vụ
   - Tìm lịch hẹn trong khoảng 9-15 giờ tới để đảm bảo gửi nhắc nhở đúng thời điểm

2. **Gửi email nhắc nhở lịch tiêm phòng và kiểm tra sức khỏe** (`reminders:send-vaccination-health`)
   - Chạy: Mỗi ngày lúc 8:00
   - Gửi email nhắc nhở cho các lịch tiêm phòng và kiểm tra sức khỏe sắp tới

### 2.3. Kiểm tra hoạt động

1. **Xem logs**: 
   ```bash
   tail -f storage/logs/laravel.log
   ```
   Tìm các dòng: `Scheduler auto-triggered`

2. **Test thủ công**:
   ```bash
   php artisan schedule:run
   ```

3. **Xem scheduled tasks**:
   ```bash
   php artisan schedule:list
   ```

4. **Test từng command riêng lẻ**:
   ```bash
   # Test gửi email nhắc nhở lịch hẹn
   php artisan appointments:send-reminders

   # Test gửi email nhắc nhở tiêm phòng và kiểm tra sức khỏe
   php artisan reminders:send-vaccination-health
   ```

### 2.4. Cấu hình trên Windows (PowerShell) - Tùy chọn

Nếu muốn đảm bảo scheduler luôn chạy ngay cả khi không có traffic:

1. **Sử dụng Task Scheduler**:
   - Mở Task Scheduler (Windows + R, gõ `taskschd.msc`)
   - Tạo task mới:
     - **Name**: Laravel Schedule
     - **Trigger**: Mỗi phút
     - **Action**: Start a program
     - **Program/script**: `php`
     - **Arguments**: `D:\KhoaLuan\pet_shop_new\artisan schedule:run`
     - **Start in**: `D:\KhoaLuan\pet_shop_new`

2. **Hoặc sử dụng PowerShell**:
   ```powershell
   $action = New-ScheduledTaskAction -Execute "php" -Argument "D:\KhoaLuan\pet_shop_new\artisan schedule:run" -WorkingDirectory "D:\KhoaLuan\pet_shop_new"
   $trigger = New-ScheduledTaskTrigger -Once -At (Get-Date) -RepetitionInterval (New-TimeSpan -Minutes 1) -RepetitionDuration (New-TimeSpan -Days 365)
   Register-ScheduledTask -TaskName "Laravel Schedule" -Action $action -Trigger $trigger
   ```

### 2.5. Cấu hình trên Linux/Unix

Thêm vào crontab:
```bash
* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
```

### 2.6. Lưu ý quan trọng

- Scheduler tự động chạy khi có request, nên nếu web không có traffic trong thời gian dài, scheduler có thể không chạy
- Để đảm bảo scheduler luôn chạy đúng giờ, có thể kết hợp với:
  - External cron service gọi route `/schedule/run` mỗi phút
  - Hoặc đảm bảo web có traffic thường xuyên (có thể setup một health check endpoint)
- Commands sẽ chỉ gửi email nếu có dữ liệu phù hợp trong database
- Đảm bảo cấu hình email (SMTP) đã được thiết lập đúng trong `.env`

---

## 3. Troubleshooting

### 3.1. Lỗi Email

#### Lỗi: "Connection could not be established"
- ✅ Kiểm tra lại MAIL_HOST, MAIL_PORT
- ✅ Kiểm tra firewall/antivirus có chặn port 587 không
- ✅ Thử đổi sang port 465 và MAIL_ENCRYPTION=ssl

#### Lỗi: "Authentication failed"
- ✅ Kiểm tra lại MAIL_USERNAME và MAIL_PASSWORD
- ✅ Đảm bảo đã tạo App Password đúng cách (đối với Gmail)
- ✅ Kiểm tra xem tài khoản có bị khóa không

#### Lỗi: "Message could not be sent"
- ✅ Kiểm tra MAIL_FROM_ADDRESS có đúng format email không
- ✅ Kiểm tra giới hạn gửi email của provider (Gmail: 500/day)

### 3.2. Lỗi Scheduler

#### Scheduler không chạy
- ✅ Kiểm tra logs: `storage/logs/laravel.log`
- ✅ Kiểm tra cache: `php artisan cache:clear`
- ✅ Test thủ công: `php artisan schedule:run`

#### Email không được gửi từ scheduler
- ✅ Kiểm tra cấu hình email trong `.env`
- ✅ Kiểm tra queue (nếu dùng queue): `php artisan queue:work`
- ✅ Xem logs để biết lỗi cụ thể
- ✅ Test command riêng lẻ để xác định vấn đề

#### Scheduler chạy quá nhiều lần
- ✅ Kiểm tra cache key `scheduler_last_run`
- ✅ Clear cache: `php artisan cache:clear`

### 3.3. Debug

Kiểm tra Laravel logs:
```bash
# Windows
type storage\logs\laravel.log

# Linux/Mac
tail -f storage/logs/laravel.log
```

Enable debug mode trong `.env`:
```env
APP_DEBUG=true
```

---

## 4. Tính năng đã được triển khai

### Email Features
✅ Form liên hệ với validation
✅ Lưu tin nhắn vào database
✅ Gửi email thông báo cho admin
✅ Email template đẹp mắt với HTML/CSS
✅ AJAX submission với loading state
✅ Error handling và user feedback
✅ Tracking IP address và User Agent
✅ Model với scopes và helper methods

### Scheduler Features
✅ Tự động chạy scheduler khi có request
✅ Rate limiting để tránh quá tải
✅ Email nhắc nhở lịch hẹn dịch vụ
✅ Email nhắc nhở lịch tiêm phòng
✅ Email nhắc nhở kiểm tra sức khỏe
✅ Logging và monitoring

---

## 5. Production Deployment Notes

Khi deploy lên production:

1. **Email Configuration**
   - ✅ Sử dụng dịch vụ SMTP chuyên nghiệp (SendGrid, Mailgun, Amazon SES)
   - ✅ Cấu hình Queue để gửi email bất đồng bộ
   - ✅ Setup monitoring để theo dõi trạng thái gửi email
   - ✅ Cấu hình retry mechanism cho failed emails

2. **Scheduler Configuration**
   - ✅ Setup cron job hoặc external cron service
   - ✅ Monitor scheduler execution
   - ✅ Setup alerting cho failed tasks

3. **Security**
   - ✅ Đảm bảo `.env` không được commit
   - ✅ Sử dụng environment variables trên server
   - ✅ Bảo vệ route `/schedule/run` bằng token
   - ✅ Giới hạn rate limiting

4. **Performance**
   - ✅ Enable caching
   - ✅ Optimize database queries
   - ✅ Use queue for background jobs
   - ✅ Monitor server resources

---

## Support

Nếu gặp vấn đề, vui lòng:
1. Check Laravel logs tại `storage/logs/laravel.log`
2. Enable debug mode: `APP_DEBUG=true` trong `.env`
3. Kiểm tra queue jobs nếu sử dụng queue
4. Test các commands riêng lẻ để xác định vấn đề
