<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nhắc nhở lịch tiêm phòng - PetShop</title>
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
        .reminder-box {
            background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
            border: 2px solid #2196F3;
            border-radius: 12px;
            padding: 25px;
            text-align: center;
            margin: 30px 0;
        }
        .reminder-box i {
            font-size: 48px;
            color: #2196F3;
            margin-bottom: 15px;
        }
        .reminder-box h2 {
            margin: 0 0 10px 0;
            color: #1565C0;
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
        .date-highlight {
            background-color: #fff;
            border: 2px solid #2196F3;
            border-radius: 8px;
            padding: 15px;
            text-align: center;
            margin: 20px 0;
        }
        .date-highlight strong {
            font-size: 24px;
            color: #1976D2;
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
                <i class="fas fa-syringe"></i>
            </div>
            <h1>Nhắc nhở lịch tiêm phòng</h1>
        </div>
        
        <div class="email-body">
            <div class="greeting">Xin chào {{ $customerName }},</div>
            
            <div class="reminder-box">
                <i class="fas fa-syringe"></i>
                <h2>Nhắc nhở lịch tiêm phòng</h2>
                <p style="color: #1565C0; margin: 0;">
                    @if($daysBefore > 1)
                        Còn {{ $daysBefore }} ngày nữa đến lịch tiêm phòng của thú cưng
                    @else
                        Sắp đến lịch tiêm phòng của thú cưng
                    @endif
                </p>
            </div>
            
            <div class="info-section">
                <div class="info-row">
                    <span class="info-label"><i class="fas fa-paw"></i> Thú cưng:</span>
                    <span class="info-value">{{ $petName }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label"><i class="fas fa-syringe"></i> Loại vắc-xin:</span>
                    <span class="info-value">{{ $vaccineName }}</span>
                </div>
            </div>

            <div class="date-highlight">
                <div style="color: #666; margin-bottom: 5px;">Ngày tiêm dự kiến:</div>
                <strong>{{ $plannedDate }}</strong>
            </div>

            <div style="background-color: #e7f3ff; border-left: 4px solid #2196F3; padding: 15px 20px; margin: 25px 0; border-radius: 4px;">
                <p style="margin: 0; font-size: 14px; color: #0c5460;">
                    <strong><i class="fas fa-info-circle"></i> Lưu ý:</strong><br>
                    • Vui lòng đưa thú cưng đến đúng lịch hẹn<br>
                    • Mang theo sổ tiêm phòng (nếu có)<br>
                    • Đảm bảo thú cưng khỏe mạnh trước khi tiêm<br>
                    • Nếu có thay đổi, vui lòng liên hệ với chúng tôi sớm nhất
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

