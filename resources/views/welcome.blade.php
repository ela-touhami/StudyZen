<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudyZen — Study Smart, Stay Zen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        body { margin: 0; padding: 0; }

        /* ===== NAVBAR ===== */
        .navbar {
            padding: 20px 60px;
            background: white;
            border-bottom: 1px solid #f3f4f6;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .logo-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #2563EB, #27AE60);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 18px;
        }

        .navbar-brand span {
            font-size: 22px;
            font-weight: 700;
            color: #1a1a1a;
        }

        .btn-login {
            padding: 10px 25px;
            border-radius: 10px;
            border: 2px solid #2563EB;
            color: #2563EB;
            background: white;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s;
        }

        .btn-login:hover {
            background: #2563EB;
            color: white;
        }

        .btn-getstarted {
            padding: 10px 25px;
            border-radius: 10px;
            border: none;
            background: linear-gradient(135deg, #2563EB, #27AE60);
            color: white;
            font-weight: 600;
            text-decoration: none;
            transition: opacity 0.2s;
        }

        .btn-getstarted:hover { opacity: 0.9; color: white; }

        /* ===== HERO ===== */
        .hero {
            background: linear-gradient(135deg, #EFF6FF 0%, #F0FDF4 100%);
            padding: 100px 60px;
            text-align: center;
        }

        .hero h1 {
            font-size: 64px;
            font-weight: 800;
            color: #1a1a1a;
            line-height: 1.1;
            margin-bottom: 20px;
        }

        .hero h1 span {
            background: linear-gradient(135deg, #2563EB, #27AE60);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero p {
            font-size: 18px;
            color: #6b7280;
            max-width: 600px;
            margin: 0 auto 40px;
            line-height: 1.7;
        }

        .hero-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
        }

        .btn-hero-primary {
            padding: 15px 35px;
            border-radius: 12px;
            border: none;
            background: linear-gradient(135deg, #2563EB, #27AE60);
            color: white;
            font-size: 16px;
            font-weight: 600;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: opacity 0.2s;
        }

        .btn-hero-primary:hover { opacity: 0.9; color: white; }

        .btn-hero-secondary {
            padding: 15px 35px;
            border-radius: 12px;
            border: 2px solid #e5e7eb;
            background: white;
            color: #1a1a1a;
            font-size: 16px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s;
        }

        .btn-hero-secondary:hover {
            border-color: #2563EB;
            color: #2563EB;
        }

        /* ===== FEATURES ===== */
        .features {
            padding: 80px 60px;
            background: white;
        }

        .features h2 {
            text-align: center;
            font-size: 40px;
            font-weight: 700;
            margin-bottom: 50px;
            color: #1a1a1a;
        }

        .feature-card {
            padding: 30px;
            border-radius: 15px;
            border: 1px solid #f3f4f6;
            height: 100%;
            transition: all 0.3s;
        }

        .feature-card:hover {
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            transform: translateY(-5px);
        }

        .feature-icon {
            width: 55px;
            height: 55px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 20px;
        }

        .feature-card h5 {
            font-weight: 700;
            font-size: 18px;
            margin-bottom: 10px;
        }

        .feature-card p {
            color: #6b7280;
            font-size: 15px;
            line-height: 1.6;
        }

        /* ===== STATS ===== */
        .stats {
            background: linear-gradient(135deg, #2563EB, #27AE60);
            padding: 60px;
            text-align: center;
            color: white;
        }

        .stat-item h3 {
            font-size: 48px;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .stat-item p {
            font-size: 16px;
            opacity: 0.85;
        }

        /* ===== HOW IT WORKS ===== */
        .how-it-works {
            padding: 80px 60px;
            background: #f9fafb;
        }

        .how-it-works h2 {
            text-align: center;
            font-size: 40px;
            font-weight: 700;
            margin-bottom: 50px;
        }

        .step-card {
            text-align: center;
            padding: 30px;
        }

        .step-number {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #2563EB, #27AE60);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 20px;
            margin: 0 auto 20px;
        }

        /* ===== CTA ===== */
        .cta {
            padding: 80px 60px;
            text-align: center;
            background: white;
        }

        .cta h2 {
            font-size: 40px;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .cta p {
            color: #6b7280;
            font-size: 18px;
            margin-bottom: 30px;
        }

        /* ===== FOOTER ===== */
        .footer {
            background: #1a1a1a;
            color: white;
            padding: 40px 60px;
            text-align: center;
        }

        .footer p {
            color: #9ca3af;
            margin: 0;
        }
    </style>
</head>
<body>

    <!-- ===== NAVBAR ===== -->
    <nav class="navbar d-flex justify-content-between align-items-center">
        <a class="navbar-brand" href="/">
            <div class="logo-icon">
                <i class="fas fa-book-open"></i>
            </div>
            <span>StudyZen</span>
        </a>
        <div class="d-flex gap-3">
            <a href="{{ route('login') }}" class="btn-login">Login</a>
            <a href="{{ route('register') }}" class="btn-getstarted">Get Started</a>
        </div>
    </nav>

    <!-- ===== HERO ===== -->
    <section class="hero">
        <h1>Study <span>Smart</span>,<br>Stay <span>Zen</span></h1>
        <p>
            The ultimate study planner for university students.
            Plan your studies, track your progress, and achieve
            your goals with AI-powered assistance.
        </p>
        <div class="hero-buttons">
            <a href="{{ route('register') }}" class="btn-hero-primary">
                Get Started <i class="fas fa-arrow-right"></i>
            </a>
            <a href="{{ route('login') }}" class="btn-hero-secondary">
                Login
            </a>
        </div>
    </section>

    <!-- ===== FEATURES ===== -->
    <section class="features">
        <h2>Everything you need to <span style="color:#2563EB;">succeed</span></h2>
        <div class="row g-4">

            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon" style="background:#EFF6FF;">
                        <i class="fas fa-calendar-alt" style="color:#2563EB;"></i>
                    </div>
                    <h5>Plan</h5>
                    <p>Organize your subjects, exams, and study sessions with our intelligent planning system. Never miss an exam again.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon" style="background:#F0FDF4;">
                        <i class="fas fa-book-open" style="color:#27AE60;"></i>
                    </div>
                    <h5>Study</h5>
                    <p>Use Pomodoro timer, track your study sessions, and get AI-powered study tips to maximize your productivity.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon" style="background:#FFF7ED;">
                        <i class="fas fa-trophy" style="color:#F39C12;"></i>
                    </div>
                    <h5>Succeed</h5>
                    <p>Track your progress, manage stress levels, and achieve your academic goals with data-driven insights.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon" style="background:#FEF2F2;">
                        <i class="fas fa-brain" style="color:#E74C3C;"></i>
                    </div>
                    <h5>AI Assistant</h5>
                    <p>Get personalized study advice, generate study sheets, and analyze your stress levels with our AI assistant.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon" style="background:#F5F3FF;">
                        <i class="fas fa-clock" style="color:#8B5CF6;"></i>
                    </div>
                    <h5>Pomodoro Timer</h5>
                    <p>Stay focused with the Pomodoro technique. Work for 25 minutes, rest for 5 minutes, and maximize your productivity.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon" style="background:#FFF1F2;">
                        <i class="fas fa-heart" style="color:#F43F5E;"></i>
                    </div>
                    <h5>Stress Tracker</h5>
                    <p>Monitor your stress levels, get personalized advice, and maintain your mental health during exam periods.</p>
                </div>
            </div>

        </div>
    </section>

    <!-- ===== STATS ===== -->
    <section class="stats">
        <div class="row g-4">
            <div class="col-md-3">
                <div class="stat-item">
                    <h3>1000+</h3>
                    <p>Students</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-item">
                    <h3>5000+</h3>
                    <p>Study Sessions</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-item">
                    <h3>98%</h3>
                    <p>Success Rate</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-item">
                    <h3>24/7</h3>
                    <p>AI Support</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== HOW IT WORKS ===== -->
    <section class="how-it-works">
        <h2>How it <span style="color:#2563EB;">works</span></h2>
        <div class="row g-4">
            <div class="col-md-3">
                <div class="step-card">
                    <div class="step-number">1</div>
                    <h5 style="font-weight:700; margin-bottom:10px;">Create Account</h5>
                    <p style="color:#6b7280;">Sign up for free and set up your student profile in seconds.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="step-card">
                    <div class="step-number">2</div>
                    <h5 style="font-weight:700; margin-bottom:10px;">Add Subjects</h5>
                    <p style="color:#6b7280;">Add your subjects, set difficulty levels and hours needed.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="step-card">
                    <div class="step-number">3</div>
                    <h5 style="font-weight:700; margin-bottom:10px;">Generate Plan</h5>
                    <p style="color:#6b7280;">Let our AI generate your personalized study plan automatically.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="step-card">
                    <div class="step-number">4</div>
                    <h5 style="font-weight:700; margin-bottom:10px;">Succeed! 🎉</h5>
                    <p style="color:#6b7280;">Follow your plan, track progress and achieve your academic goals.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== CTA ===== -->
    <section class="cta">
        <h2>Ready to <span style="color:#2563EB;">Study Smart</span>?</h2>
        <p>Join thousands of students who are already using StudyZen</p>
        <a href="{{ route('register') }}" class="btn-hero-primary d-inline-flex">
            Get Started for Free <i class="fas fa-arrow-right ms-2"></i>
        </a>
    </section>

    <!-- ===== FOOTER ===== -->
    <footer class="footer">
        <div class="d-flex justify-content-center align-items-center gap-2 mb-2">
            <div class="logo-icon" style="width:30px; height:30px; font-size:14px;">
                <i class="fas fa-book-open"></i>
            </div>
            <span style="font-weight:700; font-size:18px;">StudyZen</span>
        </div>
        <p>© 2026 StudyZen. Study Smart, Stay Zen. 🧘</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>