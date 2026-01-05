<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Poppins', sans-serif; }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background:
                radial-gradient(900px circle at 18% 18%, rgba(0,77,90,0.55), transparent 58%),
                radial-gradient(750px circle at 82% 25%, rgba(0,77,90,0.35), transparent 55%),
                radial-gradient(650px circle at 50% 110%, rgba(255,255,255,0.08), transparent 55%),
                linear-gradient(145deg, #001e24, #004d5a 55%, #001417);
            color: #eef5f2;
        }

        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background-image: radial-gradient(rgba(255,255,255,0.04) 1px, transparent 1px);
            background-size: 3px 3px;
            pointer-events: none;
        }

        /* (batik accent removed - back to original plain gradient background) */

        .login-box {
            width: 100%;
            max-width: 420px;
            padding: 38px 36px 40px;
            background: rgba(255,255,255,0.08);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-radius: 26px;
            box-shadow: 0 30px 80px rgba(0,0,0,0.45);
            position: relative;
            isolation: isolate;
        }

        .login-box::before {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: 26px;
            padding: 1px;
            background: linear-gradient(135deg,
                rgba(255,255,255,0.35),
                rgba(0,77,90,0.95),
                rgba(255,255,255,0.18)
            );
            -webkit-mask:
                linear-gradient(#000 0 0) content-box,
                linear-gradient(#000 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            pointer-events: none;
            filter: drop-shadow(0 0 14px rgba(0,77,90,0.40));
            z-index: -1;

        }

        .login-box h1 {
            text-align: center;
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .login-box p {
            text-align: center;
            font-size: 13.5px;
            opacity: 0.85;
            margin-bottom: 28px;
        }

        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; font-size: 13px; margin-bottom: 6px; opacity: 0.9; }
        .form-group input {
            width: 100%; padding: 12px 14px; border-radius: 14px; border: none; outline: none; font-size: 14px;
            background: rgba(255,255,255,0.15); color: #fff;
        }
        .form-group input::placeholder { color: rgba(255,255,255,0.6); }

        .login-btn {
            width: 100%; margin-top: 8px; padding: 12px; border: none; border-radius: 999px;
            background: linear-gradient(180deg, rgba(0,92,108,1), rgba(0,77,90,1));
            color: #fff; font-size: 14px; font-weight: 600; cursor: pointer;
            box-shadow: 0 14px 34px rgba(0,0,0,0.40);
            transition: filter .15s ease, box-shadow .15s ease, transform .15s ease;
            position: relative;
            isolation: isolate;
        }
        .login-btn::before {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: 999px;
            padding: 1px;
            background: linear-gradient(135deg,
                rgba(255,255,255,0.40),
                rgba(0,77,90,0.95),
                rgba(255,255,255,0.20)
            );
            -webkit-mask:
                linear-gradient(#000 0 0) content-box,
                linear-gradient(#000 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            pointer-events: none;
            opacity: 0.85;
            filter: drop-shadow(0 0 12px rgba(0,77,90,0.55));
            z-index: -1;
        }
        .login-btn:hover {
            filter: brightness(1.06);
            box-shadow: 0 18px 48px rgba(0,0,0,0.50);
            transform: translateY(-1px);
        }

        .footer-text { text-align: center; margin-top: 22px; font-size: 12px; opacity: 0.6; }

        .error { color: #ffb3b3; font-size: 12px; margin-top: 6px; }
    </style>
</head>
<body>

    <div class="login-box">
        <h1>Login</h1>
        <p>Sistem Informasi Nilai dan Absensi Siswa (SINIDA)</p>

        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            <div class="form-group">
                <label>Username</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="Masukkan username" />
                @error('email')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Masukkan password" />
                @error('password')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <button class="login-btn" type="submit">Masuk</button>
        </form>

        <div class="footer-text">
            © 2025 SINIDA – Madrasah Aliyah Baiman
        </div>
    </div>

</body>
</html>
