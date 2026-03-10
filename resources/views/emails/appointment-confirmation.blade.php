<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xác nhận đặt lịch thành công - PetShop</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background-color: #f5f5f5;
            line-height: 1.6;
        }
        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
        }
        .email-header {
            background: linear-gradient(135deg, #FF6B9D 0%, #C44569 100%);
            padding: 40px 30px;
            text-align: center;
        }
        .icon-container {
            margin-bottom: 20px;
        }
        .icon-container i {
            font-size: 48px;
            color: #ffffff;
        }
        .email-header h1 {
            margin: 0;
            color: #ffffff;
            font-size: 28px;
            font-weight: 600;
        }
        .email-body {
            padding: 40px 30px;
        }
        .greeting {
            font-size: 18px;
            color: #333333;
            margin-bottom: 20px;
            font-weight: 500;
        }
        .success-box {
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
            border: 2px solid #28a745;
            border-radius: 12px;
            padding: 25px;
            text-align: center;
            margin: 30px 0;
        }
        .success-box i {
            font-size: 48px;
            color: #28a745;
            margin-bottom: 15px;
        }
        .success-box h2 {
            margin: 0 0 10px 0;
            color: #155724;
            font-size: 22px;
        }
        .info-section {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 25px;
            margin: 25px 0;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #e9ecef;
        }
        .info-row:last-child {
            border-bottom: none;
        }
        .info-label {
            font-weight: 600;
            color: #495057;
            font-size: 15px;
        }
        .info-value {
            color: #212529;
            font-size: 15px;
            text-align: right;
        }
        .note-box {
            background-color: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px 20px;
            margin: 25px 0;
            border-radius: 4px;
        }
        .note-box p {
            margin: 0;
            font-size: 14px;
            color: #856404;
        }
        .footer {
            background-color: #f8f9fa;
            padding: 30px;
            text-align: center;
            border-top: 1px solid #e9ecef;
        }
        .footer-text {
            font-size: 14px;
            color: #666666;
            margin: 5px 0;
        }
        .footer-logo {
            color: #FF6B9D;
            font-weight: 600;
            font-size: 18px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="email-header">
            <div class="icon-container">
                <i class="fas fa-calendar-check"></i>
            </div>
            <h1>Xác nhận đặt lịch</h1>
        </div>
        
        <div class="email-body">
            <div class="greeting">Xin chào {{ $customerName }},</div>
            
            <div class="success-box">
                <i class="fas fa-check-circle"></i>
                <h2>Đặt lịch thành công!</h2>
                <p style="color: #155724; margin: 0;">Chúng tôi đã nhận được yêu cầu đặt lịch của bạn.</p>
            </div>
            
            <div class="info-section">
                <div class="info-row">
                    <span class="info-label"><i class="fas fa-paw"></i> Thú cưng:</span>
                    <span class="info-value">{{ $petName }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label"><i class="fas fa-concierge-bell"></i> Loại dịch vụ:</span>
                    <span class="info-value">{{ $serviceType }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label"><i class="fas fa-clock"></i> Thời gian hẹn:</span>
                    <span class="info-value"><strong>{{ $appointmentTime }}</strong></span>
                </div>
                <div class="info-row">
                    <span class="info-label"><i class="fas fa-user"></i> Người đặt:</span>
                    <span class="info-value">{{ $customerName }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label"><i class="fas fa-phone"></i> Số điện thoại:</span>
                    <span class="info-value">{{ $customerPhone }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label"><i class="fas fa-info-circle"></i> Trạng thái:</span>
                    <span class="info-value"><strong style="color: #ffc107;">Chờ xác nhận</strong></span>
                </div>
            </div>

            @if($note && $note !== 'Không có')
            <div class="note-box">
                <p><strong><i class="fas fa-sticky-note"></i> Ghi chú:</strong> {{ $note }}</p>
            </div>
            @endif

            <div class="note-box">
                <p>
                    <strong><i class="fas fa-bell"></i> Lưu ý:</strong><br>
                    • Chúng tôi sẽ liên hệ với bạn để xác nhận lịch hẹn trong thời gian sớm nhất<br>
                    • Bạn sẽ nhận được email nhắc nhở trước 12 giờ từ thời gian hẹn<br>
                    • Nếu có thay đổi, vui lòng liên hệ với chúng tôi
                </p>
            </div>
        </div>
        
        <div class="footer">
            <div class="footer-logo">
                <i class="fas fa-paw"></i> PetShop
            </div>
            <div class="footer-text">
                Email này được gửi tự động, vui lòng không trả lời.
            </div>
            <div class="footer-text">
                Nếu bạn có thắc mắc, vui lòng liên hệ bộ phận hỗ trợ của chúng tôi.
            </div>
            <div class="footer-text" style="margin-top: 20px; padding-top: 20px; border-top: 1px solid #e9ecef; color: #999999; font-size: 12px;">
                © {{ date('Y') }} PetShop. Tất cả quyền được bảo lưu.
            </div>
        </div>
    </div>
</body>
</html>

