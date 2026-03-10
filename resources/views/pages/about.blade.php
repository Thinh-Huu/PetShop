@extends('layouts.app')

@section('content')
<style>
    .about-hero {
        background: linear-gradient(135deg, #FFE5EC 0%, #FFF8F3 100%);
        padding: 100px 0 80px;
        margin-bottom: 60px;
        border-radius: 20px;
        position: relative;
        overflow: hidden;
        border: 2px solid #FFD4E5;
    }
    
    .about-hero::before {
        content: '\f1b0';
        font-family: 'Font Awesome 6 Free';
        font-weight: 900;
        position: absolute;
        font-size: 300px;
        top: -80px;
        right: -50px;
        opacity: 0.08;
        transform: rotate(-15deg);
    }
    
    .about-hero h1 {
        font-size: 3rem;
        font-weight: 800;
        color: #FF6B9D;
        margin-bottom: 20px;
        position: relative;
        z-index: 1;
    }
    
    .about-hero p {
        font-size: 1.2rem;
        color: #7F8C8D;
        max-width: 700px;
        margin: 0 auto;
        position: relative;
        z-index: 1;
    }
    
    .section-title {
        font-size: 2.2rem;
        font-weight: 700;
        color: #2C3E50;
        margin-bottom: 40px;
        text-align: center;
        position: relative;
        padding-bottom: 15px;
    }
    
    .section-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 4px;
        background: linear-gradient(90deg, #FF6B9D, #FFA8C5);
        border-radius: 2px;
    }
    
    .feature-card {
        background: #FFFFFF;
        border-radius: 15px;
        padding: 40px 30px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        height: 100%;
        border: 2px solid transparent;
    }
    
    .feature-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 8px 25px rgba(255, 107, 157, 0.2);
        border-color: #FFD4E5;
    }
    
    .feature-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #FF6B9D, #FFA8C5);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        color: white;
        margin: 0 auto 25px;
        box-shadow: 0 4px 15px rgba(255, 107, 157, 0.3);
    }
    
    .feature-card h3 {
        font-size: 1.4rem;
        font-weight: 700;
        color: #2C3E50;
        margin-bottom: 15px;
    }
    
    .feature-card p {
        color: #7F8C8D;
        line-height: 1.8;
        margin-bottom: 0;
    }
    
    .mission-section {
        background: linear-gradient(135deg, #FFF8F3 0%, #FFE5EC 100%);
        border-radius: 20px;
        padding: 60px 50px;
        margin: 60px 0;
        border: 2px solid #FFD4E5;
    }
    
    .mission-section h2 {
        color: #FF6B9D;
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 20px;
    }
    
    .mission-section p {
        color: #2C3E50;
        font-size: 1.1rem;
        line-height: 1.9;
        margin-bottom: 15px;
    }
    
    .stats-section {
        background: white;
        border-radius: 20px;
        padding: 50px 30px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        margin: 60px 0;
    }
    
    .stat-item {
        text-align: center;
        padding: 20px;
    }
    
    .stat-number {
        font-size: 3rem;
        font-weight: 800;
        color: #FF6B9D;
        margin-bottom: 10px;
        display: block;
    }
    
    .stat-label {
        font-size: 1.1rem;
        color: #7F8C8D;
        font-weight: 500;
    }
    
    .team-section {
        margin: 60px 0;
    }
    
    @media (max-width: 768px) {
        .about-hero h1 {
            font-size: 2rem;
        }
        
        .about-hero p {
            font-size: 1rem;
        }
        
        .section-title {
            font-size: 1.8rem;
        }
        
        .mission-section {
            padding: 40px 30px;
        }
        
        .stat-number {
            font-size: 2.5rem;
        }
    }
</style>

<div class="container">
    <!-- Hero Section -->
    <div class="about-hero text-center">
        <h1><i class="fas fa-paw me-2"></i> Về Pet Shop</h1>
        <p>Nơi chăm sóc thú cưng của bạn như chính gia đình chúng tôi</p>
    </div>

    <!-- Mission Section -->
    <div class="mission-section">
        <h2><i class="fas fa-heart me-2"></i> Sứ mệnh của chúng tôi</h2>
        <p>
            Pet Shop được thành lập với sứ mệnh mang đến dịch vụ chăm sóc thú cưng tốt nhất, 
            giúp các bé luôn khỏe mạnh, hạnh phúc và được yêu thương. Chúng tôi hiểu rằng 
            thú cưng không chỉ là động vật nuôi mà là thành viên quan trọng trong gia đình bạn.
        </p>
        <p>
            Với đội ngũ bác sĩ thú y giàu kinh nghiệm, trang thiết bị y tế hiện đại và 
            không gian thân thiện, chúng tôi cam kết mang đến trải nghiệm tuyệt vời nhất 
            cho cả thú cưng và chủ nhân.
        </p>
    </div>

    <!-- Stats Section -->
    <div class="stats-section">
        <div class="row">
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <span class="stat-number">5000+</span>
                    <span class="stat-label">Khách hàng tin tưởng</span>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <span class="stat-number">10+</span>
                    <span class="stat-label">Năm kinh nghiệm</span>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <span class="stat-number">15+</span>
                    <span class="stat-label">Bác sĩ chuyên nghiệp</span>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <span class="stat-number">98%</span>
                    <span class="stat-label">Khách hàng hài lòng</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div class="team-section">
        <h2 class="section-title">Tại sao chọn Pet Shop?</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-user-md"></i>
                    </div>
                    <h3>Đội ngũ chuyên nghiệp</h3>
                    <p>
                        Bác sĩ thú y được đào tạo bài bản, có chứng chỉ hành nghề và 
                        nhiều năm kinh nghiệm trong lĩnh vực chăm sóc thú cưng.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-hospital"></i>
                    </div>
                    <h3>Trang thiết bị hiện đại</h3>
                    <p>
                        Hệ thống máy móc, thiết bị y tế được nhập khẩu từ các nước 
                        phát triển, đảm bảo chất lượng khám chữa bệnh tốt nhất.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3>Chăm sóc tận tâm</h3>
                    <p>
                        Chúng tôi đối xử với mỗi thú cưng như thành viên gia đình, 
                        luôn lắng nghe và thấu hiểu nhu cầu của các bé.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                    <h3>Giá cả hợp lý</h3>
                    <p>
                        Chính sách giá cả minh bạch, nhiều gói dịch vụ ưu đãi 
                        phù hợp với mọi nhu cầu và ngân sách của khách hàng.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3>Phục vụ linh hoạt</h3>
                    <p>
                        Thời gian làm việc linh động, hỗ trợ đặt lịch hẹn trực tuyến 
                        và dịch vụ cấp cứu 24/7 cho các trường hợp khẩn cấp.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-home"></i>
                    </div>
                    <h3>Không gian thân thiện</h3>
                    <p>
                        Phòng khám được thiết kế rộng rãi, sạch sẽ, thoải mái 
                        giúp thú cưng cảm thấy thoải mái và giảm căng thẳng.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Call to Action -->
    <div class="text-center mb-5">
        <h3 class="mb-4" style="color: #2C3E50;">Sẵn sàng chăm sóc thú cưng của bạn?</h3>
        <a href="{{ route('appointments.create') }}" class="btn btn-lg" style="background: linear-gradient(90deg, #FF6B9D, #FFA8C5); color: white; padding: 15px 40px; border-radius: 50px; font-weight: 600; border: none;">
            <i class="fas fa-calendar-check me-2"></i>Đặt lịch ngay
        </a>
    </div>
</div>
@endsection

