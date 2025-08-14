<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Nama Perusahaan</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <div style="text-align: center; margin-bottom: 20px;">
                <a href="/">
                    <h1 class="logo" style="font-size: 2rem;">NAMA PERUSAHAAN</h1>
                </a>
            </div>

            <form method="POST" action="{{ route('login.submit') }}">
                @csrf
                <div class="form-group">
                    <label for="email">Email</label>
                    <input id="email" class="form-input" type="email" name="email" value="{{ old('email') }}" required autofocus>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input id="password" class="form-input" type="password" name="password" required>
                </div>

                @if ($errors->any())
                    <div style="color: #e53e3e; font-size: 0.875rem; margin-bottom: 1rem;">
                        {{ $errors->first('email') }}
                    </div>
                @endif

                <div style="margin-top: 1.5rem;">
                    <button type="submit" class="btn-primary">Log In</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>