
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">

    <title>Login | C-PIMS</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            min-height: 100vh;
            display: flex;
            background: linear-gradient(135deg, #e8eff5, #f8fafc);
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-container {
            width: 100%;
            max-width: 440px;
            background: white;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 12px 35px rgba(15, 23, 42, 0.09);
        }

        .back-button {
            display: inline-block;
            color: #173b57;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 25px;
        }

        .back-button:hover {
            color: #287a70;
        }

        .logo {
            text-align: center;
            font-size: 45px;
            margin-bottom: 12px;
        }

        h1 {
            text-align: center;
            color: #173b57;
            font-size: 27px;
            margin-bottom: 8px;
        }

        .subtitle {
            text-align: center;
            color: #64748b;
            margin-bottom: 30px;
            font-size: 13px;
            line-height: 1.6;
        }

        label {
            display: block;
            color: #334155;
            font-weight: bold;
            margin-bottom: 8px;
            font-size: 14px;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 13px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        input:focus {
            outline: 2px solid #287a70;
            border-color: #287a70;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 22px;
            color: #475569;
            font-size: 14px;
            font-weight: normal;
        }

        .login-button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 8px;
            background: #173b57;
            color: white;
            font-weight: bold;
            font-size: 15px;
            cursor: pointer;
            transition: 0.2s;
        }

        .login-button:hover {
            background: #287a70;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .footer {
            text-align: center;
            color: #94a3b8;
            font-size: 12px;
            margin-top: 25px;
            line-height: 1.7;
        }

        @media (max-width: 480px) {
            .login-container {
                padding: 28px 22px;
            }
        }
    </style>
</head>

<body>

<div class="login-container">

    <a href="{{ route('home') }}" class="back-button">
        &larr; Back to Homepage
    </a>

    <div class="logo">🏗️</div>

    <h1>C-PIMS Login</h1>

    <p class="subtitle">
        Construction Project Issue & Progress Management System
    </p>

    @if (session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="error">
            {{ $errors->first() }}
        </div>
    @endif

    <form
        id="loginForm"
        method="POST"
        action="{{ route('login.submit') }}"
        autocomplete="off"
    >
        @csrf

        <label for="email">Email Address</label>

        <input
            type="email"
            id="email"
            name="email"
            value="{{ session('success') ? '' : old('email') }}"
            placeholder="Enter your email"
            autocomplete="off"
            required
            autofocus
        >

        <label for="password">Password</label>

        <input
            type="password"
            id="password"
            name="password"
            placeholder="Enter your password"
            autocomplete="new-password"
            required
        >

        <label class="remember">
            <input type="checkbox" name="remember" value="1">
            Remember me
        </label>

        <button type="submit" class="login-button">
            Login to C-PIMS
        </button>

    </form>

    <div class="footer">
        Construction Project Issue & Progress Management System
        <br>
        Diploma Software Engineering Project
    </div>

</div>

@if (session('success'))
<script>
    // Clear login fields after logout.
    window.addEventListener('pageshow', function () {
        const email = document.getElementById('email');
        const password = document.getElementById('password');
        const remember = document.querySelector(
            'input[name="remember"]'
        );

        if (email) email.value = '';
        if (password) password.value = '';
        if (remember) remember.checked = false;
    });
</script>
@endif

</body>
</html>
