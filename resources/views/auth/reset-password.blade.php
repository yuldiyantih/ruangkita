<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - RuangKita</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f0f5f2;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .card {
            background: #ffffff;
            width: 100%;
            max-width: 440px;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.08);
        }

        .brand {
            text-align: center;
            color: #166534;
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        h2 {
            text-align: center;
            color: #1f2937;
            margin-bottom: 10px;
        }

        .description {
            text-align: center;
            color: #6b7280;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 28px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: bold;
            color: #374151;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
        }

        input:focus {
            border-color: #166534;
            box-shadow: 0 0 0 3px rgba(22, 101, 52, 0.1);
        }

        input[readonly] {
            background: #f9fafb;
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            padding-right: 80px;
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #166534;
            cursor: pointer;
            font-size: 12px;
        }

        .btn-reset {
            width: 100%;
            padding: 14px;
            background: #166534;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-reset:hover {
            background: #14532d;
        }

        .back-login {
            text-align: center;
            margin-top: 22px;
        }

        .back-login a {
            color: #166534;
            text-decoration: none;
            font-size: 14px;
        }

        .error-box {
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
            padding: 12px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .error-box ul {
            margin: 0;
            padding-left: 18px;
        }
    </style>
</head>

<body>

    <div class="card">

        <div class="brand">RuangKita</div>

        <h2>Reset Password</h2>

        <p class="description">
            Silakan buat password baru untuk akun Anda.
        </p>

        @if ($errors->any())
        <div class="error-box">
            <ul>
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="{{ route('password.update') }}">

            @csrf

            <input type="hidden"
                name="token"
                value="{{ $token }}">

            <div class="form-group">
                <label for="email">Email</label>

                <input type="email"
                    id="email"
                    name="email"
                    value="{{ old('email', $email ?? request('email')) }}"
                    readonly
                    required>
            </div>

            <div class="form-group">
                <label for="password">Password Baru</label>

                <div class="password-wrapper">
                    <input type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password baru"
                        autocomplete="new-password"
                        minlength="8"
                        required>

                    <button type="button"
                        class="toggle-password"
                        onclick="togglePassword('password', this)">
                        Lihat
                    </button>
                </div>
            </div>

            <div class="form-group">
                <label for="password_confirmation">
                    Konfirmasi Password
                </label>

                <div class="password-wrapper">
                    <input type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Ulangi password baru"
                        autocomplete="new-password"
                        minlength="8"
                        required>

                    <button type="button"
                        class="toggle-password"
                        onclick="togglePassword('password_confirmation', this)">
                        Lihat
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-reset">
                Reset Password
            </button>

        </form>

        <div class="back-login">
            <a href="{{ route('login') }}">
                Kembali ke Login
            </a>
        </div>

    </div>

    <script>
        function togglePassword(id, button) {
            const input = document.getElementById(id);

            if (input.type === 'password') {
                input.type = 'text';
                button.textContent = 'Sembunyikan';
            } else {
                input.type = 'password';
                button.textContent = 'Lihat';
            }
        }
    </script>

</body>

</html>