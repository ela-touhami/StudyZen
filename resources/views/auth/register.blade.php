<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudyZen — Register</title>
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

        .left-side h2 { font-size: 32px; font-weight: 700; margin-bottom: 15px; }
        .left-side p { font-size: 16px; opacity: 0.85; text-align: center; }

        .right-side {
            width: 55%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: white;
            padding: 40px;
            overflow-y: auto;
        }

        .register-box { width: 100%; max-width: 420px; }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 25px;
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

        .logo span { font-size: 22px; font-weight: 700; color: #1a1a1a; }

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

        .btn-register {
            width: 100%;
            padding: 13px;
            border-radius: 10px;
            border: none;
            background: linear-gradient(135deg, #2563EB, #27AE60);
            color: white;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-register:hover { opacity: 0.9; }
    </style>
</head>
<body>

    <!-- Left Side -->
    <div class="left-side">
        <div class="book-icon">
            <i class="fas fa-book-open"></i>
        </div>
        <h2>Join StudyZen!</h2>
        <p>Start your journey to academic excellence today</p>
        <div style="margin-top:40px; font-size:80px;">📚</div>
    </div>

    <!-- Right Side -->
    <div class="right-side">
        <div class="register-box">

            <div class="logo">
                <div class="logo-icon">
                    <i class="fas fa-book-open"></i>
                </div>
                <span>StudyZen</span>
            </div>

            <h3 style="font-weight:700; margin-bottom:5px;">Create Account</h3>
            <p style="color:#6b7280; margin-bottom:20px;">Join thousands of students today!</p>

            @if($errors->any())
                <div class="alert alert-danger rounded-3">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Name -->
                <div class="mb-3">
                    <label class="form-label fw-500">Full Name</label>
                    <input type="text"
                           name="name"
                           class="form-control"
                           placeholder="Ahmed Ben Ali"
                           value="{{ old('name') }}"
                           required>
                </div>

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

                <!-- Confirm Password -->
                <div class="mb-4">
                    <label class="form-label fw-500">Confirm Password</label>
                    <input type="password"
                           name="password_confirmation"
                           class="form-control"
                           placeholder="••••••••"
                           required>
                </div>

                <button type="submit" class="btn-register">
                    Create Account
                </button>

                <div style="text-align:center; margin-top:15px; color:#6b7280; font-size:14px;">
                    Already have an account?
                    <a href="{{ route('login') }}" style="color:#2563EB; font-weight:600;">
                        Login
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>