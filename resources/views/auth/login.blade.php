<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — {{ config('inventory.store_name', 'Retail Store') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --brand-primary: #4A2C1D;
            --brand-primary-dark: #321C11;
            --brand-primary-light: #6E422C;
            --brand-bg: #FAF7F4;
            --brand-border: #E6DDD5;
            --brand-text: #2A1B12;
        }
        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            font-weight: 400 !important;
            background: radial-gradient(circle at top right, #F3E9E2 0%, #FAF7F4 55%, #F5EFEA 100%);
            color: var(--brand-text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            -webkit-font-smoothing: antialiased;
        }
        body *:not(.bi) {
            font-weight: 400 !important;
        }
        .login-card {
            border: 1px solid var(--brand-border);
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(42, 27, 18, 0.08);
            max-width: 430px;
            width: 100%;
            background-color: #FFFFFF;
            padding: 2.25rem;
        }
        .brand-icon {
            width: 52px;
            height: 52px;
            border-radius: 10px;
            background: linear-gradient(135deg, #6E422C 0%, #4A2C1D 60%, #321C11 100%);
            box-shadow: 0 4px 12px rgba(74, 44, 29, 0.25);
            color: #FFFFFF;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
        }
        .form-control, .input-group-text {
            border-radius: 8px;
            border-color: #D8CCC2;
            color: var(--brand-text);
        }
        .form-control:focus {
            border-color: var(--brand-primary-light);
            box-shadow: 0 0 0 3px rgba(74, 44, 29, 0.14);
        }
        .form-check-input {
            border-radius: 5px;
            border-color: #C7B9AE;
        }
        .form-check-input:checked {
            background-color: var(--brand-primary);
            border-color: var(--brand-primary);
        }
        .alert {
            border-radius: 8px;
        }
        .btn {
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            transition: all 0.18s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .btn-primary {
            background: linear-gradient(135deg, #6E422C 0%, #4A2C1D 60%, #381F13 100%);
            border: 1px solid #381F13;
            color: #FFFFFF;
            box-shadow: 0 3px 10px rgba(74, 44, 29, 0.26);
        }
        .btn-primary:hover, .btn-primary:focus-visible {
            background: linear-gradient(135deg, #7D4C33 0%, #583422 60%, #422517 100%);
            border-color: #321C11;
            color: #FFFFFF;
            box-shadow: 0 5px 14px rgba(74, 44, 29, 0.34);
            transform: translateY(-1px);
        }
        .btn-outline-secondary {
            background: linear-gradient(180deg, #FFFFFF 0%, #FAF7F4 100%);
            border-color: #D8CCC2 !important;
            color: var(--brand-primary);
        }
        .btn-outline-secondary:hover {
            background: linear-gradient(180deg, #F4ECE6 0%, #EAE0D7 100%);
            color: var(--brand-primary-dark);
        }
        .input-group > :not(:first-child):not(.dropdown-menu) {
            border-top-left-radius: 0;
            border-bottom-left-radius: 0;
        }
        .input-group > :not(:last-child):not(.dropdown-menu) {
            border-top-right-radius: 0;
            border-bottom-right-radius: 0;
        }
        @media (max-width: 575.98px) {
            body {
                padding: 1rem;
            }
            .login-card {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="text-center mb-4">
            <span class="brand-icon mb-3">
                <i class="bi bi-shop"></i>
            </span>
            <h1 class="h4 mb-1" style="color: var(--brand-primary-dark);">{{ config('inventory.store_name', 'Retail Store') }}</h1>
            <p class="text-muted small mb-0">Sign in to your account</p>
        </div>

        @if (session('success'))
            <div class="alert alert-success small py-2 d-flex align-items-center gap-2">
                <i class="bi bi-check-circle-fill"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger small py-2">
                @foreach ($errors->all() as $error)
                    <div><i class="bi bi-exclamation-circle-fill me-1"></i>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label fw-medium small">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-envelope text-muted"></i></span>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="Enter your email" required autofocus>
                </div>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label fw-medium small">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-lock text-muted"></i></span>
                    <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" placeholder="Enter your password" required>
                    <button type="button" class="btn btn-outline-secondary border-start-0" id="togglePassword" aria-label="Toggle password visibility" style="border-color: #dee2e6;">
                        <i class="bi bi-eye" id="togglePasswordIcon"></i>
                    </button>
                </div>
            </div>

            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                <label class="form-check-label small text-muted" for="remember">Keep me signed in</label>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                <i class="bi bi-box-arrow-in-right me-1"></i> Sign In
            </button>
        </form>
    </div>

    <script>
        const toggleBtn = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const toggleIcon = document.getElementById('togglePasswordIcon');

        toggleBtn.addEventListener('click', () => {
            const isHidden = passwordInput.type === 'password';
            passwordInput.type = isHidden ? 'text' : 'password';
            toggleIcon.classList.toggle('bi-eye', !isHidden);
            toggleIcon.classList.toggle('bi-eye-slash', isHidden);
        });
    </script>
</body>
</html>
