<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $subject }}</title>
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
        .intro-text {
            font-size: 16px;
            color: #666666;
            margin-bottom: 30px;
            line-height: 1.8;
        }
        .otp-container {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border: 2px dashed #FF6B9D;
            border-radius: 12px;
            padding: 30px;
            text-align: center;
            margin: 30px 0;
        }
        .otp-label {
            font-size: 14px;
            color: #666666;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 15px;
            font-weight: 600;
        }
        .otp-code {
            font-size: 42px;
            font-weight: 700;
            color: #FF6B9D;
            letter-spacing: 8px;
            font-family: 'Courier New', monospace;
            margin: 10px 0;
        }
        .warning-box {
            background-color: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px 20px;
            margin: 30px 0;
            border-radius: 4px;
        }
        .warning-box p {
            margin: 0;
            font-size: 14px;
            color: #856404;
        }
        .warning-box strong {
            display: block;
            margin-bottom: 5px;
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
        .icon-container {
            margin-bottom: 20px;
        }
        .icon-container i {
            font-size: 48px;
            color: #FF6B9D;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="email-header">
            <div class="icon-container">
                <i class="fas fa-shield-alt"></i>
            </div>
            <h1>{{ $subject }}</h1>
        </div>
        
        <div class="email-body">
            <div class="greeting">Xin chào,</div>
            
            <div class="intro-text">
                {{ $intro }}
            </div>
            
            <div class="otp-container">
                <div class="otp-label">Mã xác thực của bạn</div>
                <div class="otp-code">{{ $code }}</div>
            </div>
            
            <div class="warning-box">
                <strong><i class="fas fa-exclamation-triangle"></i> Lưu ý quan trọng:</strong>
                <p>
                    • Mã OTP chỉ có hiệu lực trong <strong>10 phút</strong><br>
                    • Không chia sẻ mã này với bất kỳ ai<br>
                    • Nếu bạn không yêu cầu mã này, vui lòng bỏ qua email này và đảm bảo tài khoản của bạn được bảo mật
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

