<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courier Express - Reset Password</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>

        :root {
            --bg-deep: #0a0d1a;
            --bg-card: rgba(15, 20, 42, 0.45);
            --bg-input: #0d1224;
            --border-glow: rgba(255, 255, 255, 0.06);
            --text-main: #ffffff;
            --text-muted: #94a3b8;
            --indigo: #6366f1;
            --purple: #8b5cf6;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-deep);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow-x: hidden;
            position: relative;
            padding: 1.5rem;
        }

        .glow-bg-1 {
            position: absolute;
            top: -10%;
            left: -10%;
            width: 600px;
            height: 600px;
            background: rgba(139, 92, 246, 0.12);
            border-radius: 50%;
            filter: blur(150px);
            pointer-events: none;
            z-index: 0;
        }

        .glow-bg-2 {
            position: absolute;
            bottom: -10%;
            right: -10%;
            width: 500px;
            height: 500px;
            background: rgba(99, 102, 241, 0.12);
            border-radius: 50%;
            filter: blur(150px);
            pointer-events: none;
            z-index: 0;
        }


        .forgot-card {
            width: 100%;
            max-width: 460px;
            background: var(--bg-card);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--border-glow);
            border-radius: 16px;
            padding: 3rem 2rem;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4);
            z-index: 1;
        }

        .avatar-container {
            display: flex;
            justify-content: center;
            margin-bottom: 1.5rem;
        }

        .avatar-circle {
            width: 68px;
            height: 68px;
            background-color: #161c33;
            border: 1px solid var(--border-glow);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
        }

        .avatar-circle i {
            font-size: 1.6rem;
            color: var(--indigo);
        }

        .form-title {
            font-size: 1.85rem;
            font-weight: 700;
            text-align: center;
            letter-spacing: -0.02em;
            margin-bottom: 0.5rem;
        }

        .form-subtitle {
            font-size: 0.875rem;
            text-align: center;
            color: var(--text-muted);
            line-height: 1.5;
            margin-bottom: 2rem;
        }

        .auth-form {
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
        }

      
        .error-alert, .success-alert {
            font-size: 0.75rem;
            padding: 0.85rem;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }

        .error-alert {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.25);
            color: #f87171;
        }

        .success-alert {
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.25);
            color: #34d399;
        }

        .input-group {
            position: relative;
        }

        .input-icon-left {
            position: absolute;
            top: 50%;
            left: 1.2rem;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 0.95rem;
            pointer-events: none;
        }

        .form-control {
            width: 100%;
            background-color: var(--bg-input);
            border: 1px solid var(--border-glow);
            border-radius: 14px;
            padding: 1rem 1rem 1rem 3rem;
            font-size: 0.9rem;
            color: var(--text-main);
            outline: none;
            transition: all 0.2s ease;
        }
        .form-control::placeholder { color: #4b5563; }

        .form-control:focus {
            border-color: var(--indigo);
            box-shadow: 0 0 12px 1px rgba(99, 102, 241, 0.25);
        }

        .btn-submit {
            background: linear-gradient(to right, var(--indigo), var(--purple));
            color: var(--text-main);
            border: none;
            border-radius: 14px;
            padding: 1rem;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            box-shadow: 0 5px 15px rgba(99, 102, 241, 0.3);
            transition: all 0.2s ease;
            margin-top: 0.5rem;
        }

        .btn-submit:hover {
            box-shadow: 0 6px 22px rgba(99, 102, 241, 0.4);
            opacity: 0.95;
        }
        .btn-submit:active { transform: scale(0.99); }

        .back-to-login {
            text-align: center;
            margin-top: 2rem;
        }

        .back-link {
            color: var(--text-muted);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: color 0.2s;
        }
        .back-link:hover { color: var(--indigo); }
    </style>
</head>
<body>

    <div class="glow-bg-1"></div>
    <div class="glow-bg-2"></div>

    <div class="forgot-card">
        <div class="avatar-container">
            <div class="avatar-circle">
                <i class="fa-solid fa-key"></i>
            </div>
        </div>

        <h2 class="form-title">Forgot Password?</h2>
        <p class="form-subtitle">Enter your registered email address below and we'll send you instructions to reset your password.</p>

        <form action="{{ route('password.email') }}" method="POST" class="auth-form">
            @csrf

            @if(session('status'))
                <div class="success-alert">
                    <i class="fa-regular fa-circle-check"></i>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="error-alert">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <div class="input-group">
                <span class="input-icon-left"><i class="fa-regular fa-envelope"></i></span>
                <input type="email" name="email" value="{{ old('email') }}" required class="form-control" placeholder="Enter your email address">
            </div>

            <button type="submit" class="btn-submit">
                <span>Send Reset Link</span>
                <i class="fa-solid fa-paper-plane text-xs"></i>
            </button>
        </form>

        <div class="back-to-login">
            <a href="{{ route('login') }}" class="back-link">
                <i class="fa-solid fa-arrow-left text-xs"></i>
                <span>Back to Sign In</span>
            </a>
        </div>
    </div>

</body>
</html>
