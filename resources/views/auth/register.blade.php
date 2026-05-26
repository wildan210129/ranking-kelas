<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Daftar Akun - Sistem Ranking Kelas</title>

    <!-- GOOGLE FONTS -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FONT AWESOME -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 30%, #4338ca 60%, #6366f1 100%);
            position: relative;
            overflow: hidden;
            -webkit-font-smoothing: antialiased;
        }

        body::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background:
                radial-gradient(circle at 30% 20%, rgba(255,255,255,0.06) 0%, transparent 50%),
                radial-gradient(circle at 70% 80%, rgba(255,255,255,0.04) 0%, transparent 50%),
                radial-gradient(circle at 50% 50%, rgba(99,102,241,0.1) 0%, transparent 60%);
            animation: bgFloat 20s ease-in-out infinite;
        }

        @keyframes bgFloat {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            33% { transform: translate(30px, -30px) rotate(1deg); }
            66% { transform: translate(-20px, 20px) rotate(-1deg); }
        }

        @keyframes fadeInUp {
            from {
                transform: translateY(30px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .login-container {
            width: 100%;
            max-width: 480px;
            padding: 20px;
            position: relative;
            z-index: 1;
            animation: fadeInUp 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .login-card {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(20px);
            border-radius: 28px;
            padding: 40px;
            box-shadow: 0 25px 80px rgba(0,0,0,0.2);
            border: 1px solid rgba(255,255,255,0.3);
        }

        .login-logo {
            text-align: center;
            margin-bottom: 28px;
        }

        .login-logo-icon {
            width: 64px;
            height: 64px;
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            margin-bottom: 12px;
            box-shadow: 0 8px 30px rgba(99,102,241,0.3);
        }

        .login-logo h2 {
            font-size: 22px;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.5px;
            margin: 0;
        }

        .login-logo p {
            color: #64748b;
            font-size: 13.5px;
            margin-top: 4px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-label {
            font-weight: 600;
            font-size: 13px;
            color: #0f172a;
            margin-bottom: 6px;
            display: block;
        }

        .input-group-custom {
            position: relative;
        }

        .input-group-custom i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 15px;
            z-index: 2;
            transition: all 0.3s ease;
        }

        .input-group-custom input {
            width: 100%;
            padding: 12px 16px 12px 46px;
            border: 2px solid #e2e8f0;
            border-radius: 14px;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            transition: all 0.3s ease;
            background: white;
        }

        .input-group-custom input:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 4px rgba(99,102,241,0.1);
        }

        .input-group-custom input:focus ~ i,
        .input-group-custom input:focus + i {
            color: #6366f1;
        }

        .btn-login {
            width: 100%;
            padding: 13px;
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            color: white;
            border: none;
            border-radius: 14px;
            font-size: 15px;
            font-weight: 700;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 14px rgba(99,102,241,0.3);
            margin-top: 10px;
        }

        .btn-login:hover {
            background: linear-gradient(135deg, #4f46e5, #3730a3);
            box-shadow: 0 8px 25px rgba(99,102,241,0.4);
            transform: translateY(-2px);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .login-footer {
            text-align: center;
            margin-top: 20px;
        }

        .login-footer a {
            color: #6366f1;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .login-footer a:hover {
            color: #4f46e5;
            text-decoration: underline;
        }

        .alert-danger {
            background: rgba(239,68,68,0.06);
            border: 1px solid rgba(239,68,68,0.15);
            border-radius: 14px;
            color: #dc2626;
            font-size: 13px;
            font-weight: 500;
        }
    </style>
</head>
<body>

<div class="login-container">

    <div class="login-card">

        <div class="login-logo">

            <div class="login-logo-icon">
                🏫
            </div>

            <h2>Daftar Akun Baru</h2>

            <p>Buat akun administrator baru anda</p>

        </div>

        @if($errors->any())
        <div class="alert alert-danger mb-3 p-3">
            @foreach ($errors->all() as $error)
                <div class="mb-1"><i class="fa-solid fa-triangle-exclamation me-2"></i>{{ $error }}</div>
            @endforeach
        </div>
        @endif

        <form method="POST" action="{{ route('register') }}">

            @csrf

            <!-- NAMA -->
            <div class="form-group">

                <label class="form-label">Nama Lengkap</label>

                <div class="input-group-custom">

                    <input id="name"
                           type="text"
                           name="name"
                           value="{{ old('name') }}"
                           placeholder="Masukkan nama lengkap anda"
                           required
                           autocomplete="name"
                           autofocus>

                    <i class="fa-solid fa-user"></i>

                </div>

            </div>

            <!-- EMAIL -->
            <div class="form-group">

                <label class="form-label">Email</label>

                <div class="input-group-custom">

                    <input id="email"
                           type="email"
                           name="email"
                           value="{{ old('email') }}"
                           placeholder="Masukkan email aktif"
                           required
                           autocomplete="email">

                    <i class="fa-solid fa-envelope"></i>

                </div>

            </div>

            <!-- PASSWORD -->
            <div class="form-group">

                <label class="form-label">Password</label>

                <div class="input-group-custom">

                    <input id="password"
                           type="password"
                           name="password"
                           placeholder="Buat password minimal 8 karakter"
                           required
                           autocomplete="new-password">

                    <i class="fa-solid fa-lock"></i>

                </div>

            </div>

            <!-- CONFIRM PASSWORD -->
            <div class="form-group">

                <label class="form-label">Konfirmasi Password</label>

                <div class="input-group-custom">

                    <input id="password-confirm"
                           type="password"
                           name="password_confirmation"
                           placeholder="Ulangi password anda"
                           required
                           autocomplete="new-password">

                    <i class="fa-solid fa-circle-check"></i>

                </div>

            </div>

            <button type="submit" class="btn-login">

                <i class="fa-solid fa-user-plus me-2"></i>

                Daftar Akun

            </button>

        </form>

        <div class="login-footer">

            <span style="color:#64748b;font-size:13px;">Sudah punya akun?</span>

            <a href="{{ route('login') }}">Masuk sekarang</a>

        </div>

    </div>

</div>

</body>
</html>
