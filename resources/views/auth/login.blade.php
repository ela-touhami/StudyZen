<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudyZen — Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        body { margin: 0; padding: 0; height: 100vh; display: flex; }

        .left-side {
            width: 45%;
            background: linear-gradient(135deg, #2563EB, #27AE60);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: white;
            padding: 40px;
        }

        .left-side .book-icon {
            width: 100px;
            height: 100px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 45px;
            margin-bottom: 30px;
        }

        .left-side h2 {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .left-side p {
            font-size: 16px;
            opacity: 0.85;
            text-align: center;
        }

        .student-illustration {
            margin-top: 40px;
            width: 160px;
            height: 160px;
            background: rgba(255,255,255,0.15);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 80px;
        }

        .right-side {
            width: 55%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: white;
            padding: 40px;
        }

        .login-box {
            width: 100%;
            max-width: 420px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 30px;
        }

        .logo-icon {
            width: 42px;
            height: 42px;
            background: linear-gradient(135deg, #2563EB, #27AE60);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 20px;
        }

        .logo span {
            font-size: 22px;
            font-weight: 700;
            color: #1a1a1a;
        }

        .form-control {
            border-radius: 10px;
            padding: 12px 15px;
            border: 1px solid #e5e7eb;
            font-size: 15px;
        }

        .form-control:focus {
            border-color: #2563EB;
            box-shadow: 0 0 0 3px rgba(37,99,235,0.1);
        }

        .role-btn {
            flex: 1;
            padding: 10px;
            border-radius: 10px;
            border: 2px solid #e5e7eb;
            background: white;
            color: #6b7280;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
        }

        .role-btn.active {
            border-color: #2563EB;
            background: #2563EB;
            color: white;
        }

        .btn-login {
            width: 100%;
            padding: 13px;
            border-radius: 10px;
            border: none;
            background: linear-gradient(135deg, #2563EB, #27AE60);
            color: white;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: opacity 0.2s;
        }

        .btn-login:hover { opacity: 0.9; }

        .social-proof {
            text-align: center;
            color: #6b7280;
            font-size: 14px;
            margin-top: 20px;
        }

        .social-proof strong { color: #2563EB; }
    </style>
</head>
<body>

    <!-- Left Side -->
    <div class="left-side">
        <div class="book-icon">
            <i class="fas fa-book-open"></i>
        </div>
        <h2>Welcome Back!</h2>
        <p>Continue your journey to academic excellence</p>
        <div class="student-illustration">🎓</div>
    </div>

    <!-- Right Side -->
    <div class="right-side">
        <div class="login-box">

            <!-- Logo -->
            <div class="logo">
                <div class="logo-icon">
                    <i class="fas fa-book-open"></i>
                </div>
                <span>StudyZen</span>
            </div>

            <h3 style="font-weight:700; margin-bottom:5px;">Login</h3>
            <p style="color:#6b7280; margin-bottom:25px;">Welcome back! Please login to your account.</p>

            <!-- Errors -->
            @if($errors->any())
                <div class="alert alert-danger rounded-3">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email -->
                <div class="mb-3">
                    <label class="form-label fw-500">Email Address</label>
                    <input type="email"
                           name="email"
                           class="form-control"
                           placeholder="student@university.com"
                           value="{{ old('email') }}"
                           required>
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <label class="form-label fw-500">Password</label>
                    <input type="password"
                           name="password"
                           class="form-control"
                           placeholder="••••••••"
                           required>
                </div>

                <!-- Submit -->
                <button type="submit" class="btn-login mt-2">
                    Login
                </button>

                <!-- Sign up link -->
                <div class="social-proof">
                    Don't have an account?
                    <a href="{{ route('register') }}" style="color:#2563EB; font-weight:600;">
                        Sign up
                    </a>
                    <br>
                    Join <strong>1000+</strong> students
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>