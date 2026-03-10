<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tin nhắn liên hệ mới</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f8f9fa;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            background: linear-gradient(135deg, #FF6B9D, #FFA8C5);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .content {
            padding: 30px;
        }
        .info-row {
            margin-bottom: 20px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 5px;
            border-left: 4px solid #FF6B9D;
        }
        .info-label {
            font-weight: bold;
            color: #FF6B9D;
            margin-bottom: 5px;
        }
        .info-value {
            color: #333;
        }
        .message-box {
            background: #fff8f3;
            border: 2px solid #FFE5EC;
            border-radius: 8px;
            padding: 20px;
            margin-top: 20px;
        }
        .footer {
            background: #2C3E50;
            color: white;
            padding: 20px;
            text-align: center;
            font-size: 14px;
        }
        .footer a {
            color: #FF6B9D;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Tin nhắn liên hệ mới</h1>
            <p style="margin: 10px 0 0 0; opacity: 0.9;">Pet Shop - Hệ thống quản lý</p>
        </div>
        
        <div class="content">
            <p style="font-size: 16px; margin-bottom: 25px;">
                Bạn có tin nhắn liên hệ mới từ website Pet Shop:
            </p>
            
            <div class="info-row">
                <div class="info-label">Họ và tên:</div>
                <div class="info-value">{{ $contact->name }}</div>
            </div>
            
            <div class="info-row">
                <div class="info-label">Số điện thoại:</div>
                <div class="info-value">{{ $contact->phone }}</div>
            </div>
            
            <div class="info-row">
                <div class="info-label">Email:</div>
                <div class="info-value">
                    <a href="mailto:{{ $contact->email }}" style="color: #FF6B9D; text-decoration: none;">
                        {{ $contact->email }}
                    </a>
                </div>
            </div>
            
            <div class="info-row">
                <div class="info-label">Chủ đề:</div>
                <div class="info-value">{{ $contact->subject_label }}</div>
            </div>
            
            <div class="info-row">
                <div class="info-label">Thời gian:</div>
                <div class="info-value">{{ $contact->created_at->format('d/m/Y H:i:s') }}</div>
            </div>
            
            <div class="message-box">
                <div class="info-label" style="margin-bottom: 10px;">Nội dung tin nhắn:</div>
                <div class="info-value" style="white-space: pre-wrap;">{{ $contact->message }}</div>
            </div>
            
            @if($contact->ip_address)
            <div style="margin-top: 20px; padding: 10px; background: #f0f0f0; border-radius: 5px; font-size: 12px; color: #666;">
                <strong>Thông tin bổ sung:</strong><br>
                IP Address: {{ $contact->ip_address }}<br>
                User Agent: {{ Str::limit($contact->user_agent, 80) }}
            </div>
            @endif
        </div>
        
        <div class="footer">
            <p style="margin: 0 0 10px 0;">
                Email này được gửi tự động từ hệ thống Pet Shop
            </p>
            <p style="margin: 0;">
                <a href="{{ url('/') }}">{{ url('/') }}</a>
            </p>
        </div>
    </div>
</body>
</html>

