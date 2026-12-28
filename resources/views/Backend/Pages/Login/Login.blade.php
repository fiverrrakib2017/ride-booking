@php
    if (auth()->guard('admin')->check()) {
        header('Location: ' . route('admin.dashboard'));
        exit;
    }
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Log In | Rider Management System</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,600,700&display=fallback">
    <!-- Font Awesome -->
    <link href="{{ asset('Backend/plugins/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- icheck bootstrap -->
    <link href="{{ asset('Backend/plugins/icheck-bootstrap/icheck-bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- Theme style -->
    <link href="{{ asset('Backend/dist/css/adminlte.min.css?v=3.2.0') }}" rel="stylesheet" type="text/css" />

    <style>
        :root {
            --brand-primary: #0f766e;
            --brand-dark: #115e59;
            --surface: #ffffff;
            --border-soft: #cbd5e1;
        }

        body.login-page {
            min-height: 100vh;
            background:
                radial-gradient(circle at top left, rgba(15, 118, 110, 0.14), transparent 42%),
                radial-gradient(circle at bottom right, rgba(30, 64, 175, 0.12), transparent 45%),
                #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }

        .login-box {
            width: 100%;
            max-width: 410px;
        }

        .login-box .card {
            border: 1px solid rgba(148, 163, 184, 0.35);
            border-radius: 16px;
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.10);
            overflow: hidden;
            background: var(--surface);
        }

        .login-header-bar {
            height: 5px;
            background: linear-gradient(90deg, var(--brand-primary), #0ea5e9);
        }

        .login-card-body {
            padding: 32px 28px 28px;
            border-radius: 16px;
        }

        .brand-logo-wrap {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 22px;
        }

        .brand-logo-box {
            width: 84px;
            height: 84px;
            border-radius: 20px;
            background: #f8fafc;
            border: 1px dashed #94a3b8;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 12px;
            padding: 10px;
        }

        .brand-logo-box img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        .brand-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
        }

        .brand-subtitle {
            font-size: 0.875rem;
            color: #64748b;
            margin: 3px 0 0;
        }

        .input-group .form-control {
            height: 46px;
            border-radius: 10px 0 0 10px;
            border-color: var(--border-soft);
            font-size: 0.95rem;
        }

        .input-group .form-control:focus {
            border-color: var(--brand-primary);
            box-shadow: none;
        }

        .input-group-text {
            background: #f8fafc;
            border-color: var(--border-soft);
            color: #475569;
            border-radius: 0 10px 10px 0;
            min-width: 44px;
            justify-content: center;
        }

        .toggle-password-btn {
            cursor: pointer;
            background: #f8fafc;
            border: 1px solid var(--border-soft);
            border-left: 0;
            color: #475569;
            padding: 0 12px;
            display: flex;
            align-items: center;
            border-radius: 0 10px 10px 0;
        }

        .toggle-password-btn:hover {
            color: var(--brand-primary);
        }

        .input-group.has-toggle .form-control {
            border-right: 0;
        }

        .btn-login {
            height: 46px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.98rem;
            background: linear-gradient(135deg, var(--brand-primary), var(--brand-dark));
            border: none;
            box-shadow: 0 8px 18px rgba(15, 118, 110, 0.25);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        .btn-login:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 22px rgba(15, 118, 110, 0.32);
            color: #fff;
        }

        .alert {
            border-radius: 10px;
            font-size: 0.88rem;
            margin-bottom: 16px;
        }

        .alert ul {
            padding-left: 18px;
            margin-bottom: 0;
        }
    </style>
</head>

<body class="hold-transition login-page">
    <div class="login-box">
        <div class="card">
            <div class="login-header-bar"></div>
            <div class="card-body login-card-body">
                <div class="brand-logo-wrap">
                    <div class="brand-logo-box">
                        <img src="{{ asset('Backend/images/it-fast.png') }}" alt="Rider Management System Logo">
                    </div>
                    <h1 class="brand-title">Welcome Back</h1>
                    <p class="brand-subtitle">Rider Management System — Admin Panel</p>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (Session::has('error-message'))
                    <div class="alert alert-danger" role="alert">
                        {{ Session::get('error-message') }}
                    </div>
                @endif

                <form id="adminLoginForm" action="{{ route('login.functionality') }}" method="POST" novalidate>
                    @csrf

                    <div class="input-group mb-3">
                        <input
                            type="text"
                            name="username"
                            class="form-control @error('username') is-invalid @enderror"
                            placeholder="Enter your username"
                            value="{{ old('username') }}"
                            autocomplete="username"
                            required
                            autofocus>
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-user"></span>
                            </div>
                        </div>
                    </div>

                    <div class="input-group has-toggle mb-4">
                        <input
                            type="password"
                            id="passwordInput"
                            name="password"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="Enter your password"
                            autocomplete="current-password"
                            required>
                        <button type="button" class="toggle-password-btn" id="togglePassword" aria-label="Show or hide password">
                            <span class="fas fa-eye" id="togglePasswordIcon"></span>
                        </button>
                    </div>

                    <button type="submit" id="loginSubmitBtn" class="btn btn-block btn-success btn-login">
                        <span id="loginBtnText">Sign In</span>
                        <i class="fas fa-sign-in-alt ml-1" id="loginBtnIcon"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- jQuery -->
    <script src="{{ asset('Backend/plugins/jquery/jquery.min.js') }}"></script>
    <!-- Bootstrap 4 -->
    <script src="{{ asset('Backend/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <!-- AdminLTE App -->
    <script src="{{ asset('Backend/dist/js/adminlte.min.js?v=3.2.0') }}"></script>

    <script>
        (function () {
            const toggleBtn = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('passwordInput');
            const toggleIcon = document.getElementById('togglePasswordIcon');
            const loginForm = document.getElementById('adminLoginForm');
            const submitBtn = document.getElementById('loginSubmitBtn');
            const btnText = document.getElementById('loginBtnText');
            const btnIcon = document.getElementById('loginBtnIcon');

            if (toggleBtn && passwordInput) {
                toggleBtn.addEventListener('click', function () {
                    const isPassword = passwordInput.type === 'password';
                    passwordInput.type = isPassword ? 'text' : 'password';
                    toggleIcon.classList.toggle('fa-eye', !isPassword);
                    toggleIcon.classList.toggle('fa-eye-slash', isPassword);
                });
            }

            if (loginForm && submitBtn) {
                loginForm.addEventListener('submit', function () {
                    submitBtn.disabled = true;
                    btnText.textContent = 'Signing in...';
                    btnIcon.className = 'fas fa-spinner fa-spin ml-1';
                });
            }
        })();
    </script>
</body>

</html>
