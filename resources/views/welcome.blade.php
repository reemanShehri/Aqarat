<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>عقارات - نظام إدارة العقارات المتكامل</title>
    <!-- خطوط Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700&display=swap" rel="stylesheet">
    <!-- أيقونات Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #e74c3c;
            --accent-color: #3498db;
            --light-color: #ecf0f1;
            --dark-color: #2c3e50;
            --gold-color: #f39c12;
            --shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Tajawal', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            color: var(--dark-color);
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* التصميم العلوي */
        header {
            background: rgba(255, 255, 255, 0.95);
            box-shadow: var(--shadow);
            padding: 15px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
        }

        .logo i {
            color: var(--secondary-color);
            font-size: 28px;
            margin-left: 10px;
        }

        .logo h1 {
            font-size: 24px;
            font-weight: 700;
            color: var(--primary-color);
        }

        .auth-buttons {
            display: flex;
            gap: 15px;
        }

        .btn {
            padding: 10px 20px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 500;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-login {
            background: transparent;
            color: var(--primary-color);
            border: 2px solid var(--primary-color);
        }

        .btn-login:hover {
            background: var(--primary-color);
            color: white;
        }

        .btn-register {
            background: var(--secondary-color);
            color: white;
            border: 2px solid var(--secondary-color);
        }

        .btn-register:hover {
            background: transparent;
            color: var(--secondary-color);
        }

        /* المحتوى الرئيسي */
        .hero {
            padding: 80px 0;
            text-align: center;
            flex: 1;
        }

        .hero-content {
            max-width: 800px;
            margin: 0 auto;
        }

        .hero h2 {
            font-size: 3rem;
            margin-bottom: 20px;
            color: var(--primary-color);
            position: relative;
            display: inline-block;
        }

        .hero h2::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: var(--secondary-color);
            border-radius: 2px;
        }

        .hero p {
            font-size: 1.2rem;
            color: #555;
            margin-bottom: 30px;
            line-height: 1.8;
        }

        .features {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-top: 50px;
            flex-wrap: wrap;
        }

        .feature {
            background: white;
            border-radius: 15px;
            padding: 25px;
            width: 250px;
            box-shadow: var(--shadow);
            transition: var(--transition);
            text-align: center;
        }

        .feature:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }

        .feature i {
            font-size: 40px;
            color: var(--accent-color);
            margin-bottom: 15px;
        }

        .feature h3 {
            font-size: 1.3rem;
            margin-bottom: 10px;
            color: var(--primary-color);
        }

        .feature p {
            color: #666;
            font-size: 0.9rem;
        }

        /* التذييل */
        footer {
            background: var(--primary-color);
            color: white;
            padding: 30px 0;
            text-align: center;
            margin-top: auto;
        }

        .footer-content {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .footer-logo {
            margin-bottom: 20px;
        }

        .footer-logo i {
            color: var(--secondary-color);
            font-size: 28px;
            margin-left: 10px;
        }

        .footer-logo span {
            font-size: 22px;
            font-weight: 700;
        }

        .footer-links {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
        }

        .footer-links a {
            color: white;
            text-decoration: none;
            transition: var(--transition);
        }

        .footer-links a:hover {
            color: var(--secondary-color);
        }

        .social-icons {
            display: flex;
            gap: 15px;
        }

        .social-icons a {
            color: white;
            font-size: 20px;
            transition: var(--transition);
        }

        .social-icons a:hover {
            color: var(--secondary-color);
            transform: translateY(-3px);
        }

        .copyright {
            margin-top: 20px;
            font-size: 0.9rem;
            color: #ccc;
        }

        /* تصميم متجاوب */
        @media (max-width: 768px) {
            .hero h2 {
                font-size: 2.2rem;
            }

            .hero p {
                font-size: 1rem;
            }

            .features {
                flex-direction: column;
                align-items: center;
            }

            .feature {
                width: 100%;
                max-width: 300px;
            }

            .header-content {
                flex-direction: column;
                gap: 15px;
            }
        }
    </style>
</head>
<body>
    <!-- الرأس -->
    <header>
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <i class="fas fa-building"></i>
                    <h1>نظام إدارة العقارات</h1>
                </div>
            @if (Route::has('login'))
                <div class="auth-buttons">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn-login">
                            <i class="fas fa-tachometer-alt"></i>
                            لوحة التحكم
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-login">
                            <i class="fas fa-sign-in-alt"></i>
                            تسجيل الدخول
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-register">
                                <i class="fas fa-user-plus"></i>
                                إنشاء حساب
                            </a>
                        @endif
                    @endauth
                </div>
            @endif
        </div>
    </header>

    <!-- المحتوى الرئيسي -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h2>نظام إدارة العقارات المتكامل</h2>
                <p>
                    نظام متكامل لإدارة العقارات يتيح لك عرض وبيع وشراء وإدارة العقارات بكل سهولة.
                    تمتع بتجربة فريدة مع واجهة مستخدم بديهية وأدوات متقدمة تساعدك في إنجاز معاملاتك العقارية بكل ثقة.
                </p>

                <div class="features">
                    <div class="feature">
                        <i class="fas fa-home"></i>
                        <h3>عرض العقارات</h3>
                        <p>تصفح آلاف العقارات المعروضة للبيع أو الإيجار بكل تفاصيلها وصورها</p>
                    </div>

                    <div class="feature">
                        <i class="fas fa-key"></i>
                        <h3>إدارة الممتلكات</h3>
                        <p>أدوات متكاملة لإدارة ممتلكاتك وتتبع حالتها واستثماراتك</p>
                    </div>

                    <div class="feature">
                        <i class="fas fa-handshake"></i>
                        <h3>وساطة عقارية</h3>
                        <p>تواصل مع وسطاء عقاريين محترفين لمساعدتك في صفقاتك</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- التذييل -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-logo">
                    <i class="fas fa-building"></i>
                    <span>عقارات</span>
                </div>

                <div class="footer-links">
                    <a href="#">عن النظام</a>
                    <a href="#">الأسئلة الشائعة</a>
                    <a href="#">اتصل بنا</a>
                    <a href="#">شروط الاستخدام</a>
                </div>

                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin"></i></a>
                </div>

                <div class="copyright">
                    &copy; 2023 نظام إدارة العقارات. جميع الحقوق محفوظة.
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
