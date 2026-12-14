
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'C-PIMS')</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #173b57;
            --primary-dark: #102c42;
            --secondary: #287a70;
            --secondary-light: #e5f3ef;
            --background: #f4f7fb;
            --surface: #ffffff;
            --text: #263746;
            --muted: #64748b;
            --border: #e2e8f0;
            --danger: #d9534f;
        }

        html {
            min-height: 100%;
            scroll-behavior: smooth;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: var(--background);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            line-height: 1.5;
        }

        /* Navigation */

        .main-nav {
            background: var(--primary);
            color: white;
            padding: 0 5%;
            min-height: 72px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            position: relative;
            z-index: 100;
            box-shadow: 0 3px 12px rgba(15, 35, 50, 0.12);
        }

        .brand {
            color: white;
            text-decoration: none;
            font-size: 23px;
            font-weight: bold;
            letter-spacing: 0.5px;
            white-space: nowrap;
        }

        .brand span {
            color: #8ee0c0;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 22px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .nav-links a {
            color: #e5edf3;
            text-decoration: none;
            font-size: 13px;
            padding: 10px 12px;
            border-radius: 6px;
            transition: background 0.2s ease, color 0.2s ease;
        }

        .nav-links a:hover {
            background: rgba(255,255,255,0.12);
            color: white;
        }

        .nav-links a.active {
            background: rgba(142, 224, 192, 0.16);
            color: #a9efd1;
            font-weight: bold;
        }

        .nav-account {
            display: flex;
            align-items: center;
            gap: 12px;
            border-left: 1px solid rgba(255,255,255,0.2);
            padding-left: 18px;
        }

        .nav-user {
            color: #dce8ef;
            font-size: 13px;
            white-space: nowrap;
        }

        .logout-form {
            display: inline;
        }

        .logout-button {
            background: var(--danger);
            color: white;
            border: none;
            padding: 9px 14px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            font-weight: bold;
            transition: background 0.2s ease;
        }

        .logout-button:hover {
            background: #bd3834;
        }

        .login-nav-button {
            background: var(--secondary);
            color: white !important;
            padding: 9px 17px !important;
            border-radius: 6px;
            font-weight: bold;
        }

        .login-nav-button:hover {
            background: #329587 !important;
        }

        .mobile-menu-button {
            display: none;
            background: transparent;
            border: 1px solid rgba(255,255,255,0.4);
            color: white;
            border-radius: 6px;
            padding: 8px 11px;
            font-size: 20px;
            cursor: pointer;
        }

        /* Main content */

        main {
            flex: 1;
            width: 100%;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 30px auto;
        }

        /* Shared visual improvements */

        input, select, textarea {
            max-width: 100%;
        }

        input:focus, select:focus, textarea:focus {
            outline-color: var(--secondary);
        }

        button, input[type="submit"] {
            font-family: inherit;
        }

        a {
            transition: color 0.2s ease;
        }

        img {
            max-width: 100%;
        }

        table {
            max-width: 100%;
        }

        /* Footer */

        footer {
            background: var(--primary-dark);
            color: #dce8ef;
            text-align: center;
            padding: 22px 15px;
            margin-top: auto;
            font-size: 13px;
            line-height: 1.8;
        }

        footer .footer-title {
            color: white;
            font-weight: bold;
            margin-bottom: 3px;
        }

        footer .footer-note {
            color: #aebfca;
            font-size: 12px;
        }

        /* Tablet */

        @media (max-width: 1050px) {
            .main-nav {
                padding: 0 3%;
            }

            .nav-right {
                gap: 12px;
            }

            .nav-links {
                gap: 1px;
            }

            .nav-links a {
                padding: 9px 8px;
                font-size: 12px;
            }

            .nav-user {
                display: none;
            }
        }

        /* Mobile */

        @media (max-width: 760px) {
            .main-nav {
                min-height: 65px;
                padding: 12px 5%;
                flex-wrap: wrap;
            }

            .mobile-menu-button {
                display: block;
            }

            .nav-right {
                display: none;
                width: 100%;
                flex-direction: column;
                align-items: stretch;
                gap: 12px;
                padding: 10px 0 8px;
            }

            .nav-right.menu-open {
                display: flex;
            }

            .nav-links {
                width: 100%;
                flex-direction: column;
                align-items: stretch;
                gap: 4px;
            }

            .nav-links a {
                display: block;
                padding: 11px 13px;
                font-size: 14px;
            }

            .nav-account {
                border-left: none;
                border-top: 1px solid rgba(255,255,255,0.2);
                padding: 13px 0 0;
                justify-content: space-between;
            }

            .nav-user {
                display: inline;
            }

            .logout-button {
                padding: 10px 16px;
            }

            .container {
                width: 94%;
                margin: 22px auto;
            }

            footer {
                padding: 18px 12px;
            }
        }

        /* Small mobile screens */

        @media (max-width: 400px) {
            .brand {
                font-size: 20px;
            }

            .nav-account {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <nav class="main-nav">

        <a href="{{ route('home') }}" class="brand">
            C-<span>PIMS</span>
        </a>

        <button
            type="button"
            class="mobile-menu-button"
            id="mobileMenuButton"
            aria-label="Toggle navigation menu"
            aria-expanded="false"
        >
            ☰
        </button>

        <div class="nav-right" id="navRight">

            <div class="nav-links">

                <a
                    href="{{ route('home') }}"
                    class="{{ request()->routeIs('home') ? 'active' : '' }}"
                >
                    Home
                </a>

                @auth

                    <a
                        href="{{ route('dashboard') }}"
                        class="{{ request()->routeIs('dashboard*') ? 'active' : '' }}"
                    >
                        Dashboard
                    </a>

                    <a
                        href="{{ route('projects.index') }}"
                        class="{{ request()->routeIs('projects.*') ? 'active' : '' }}"
                    >
                        Projects
                    </a>

                    <a
                        href="{{ route('issues.index') }}"
                        class="{{ request()->routeIs('issues.*') ? 'active' : '' }}"
                    >
                        Issues
                    </a>

                    <a
                        href="{{ route('tasks.index') }}"
                        class="{{ request()->routeIs('tasks.*') ? 'active' : '' }}"
                    >
                        Tasks
                    </a>

                    <a
                        href="{{ route('reports.index') }}"
                        class="{{ request()->routeIs('reports.*') ? 'active' : '' }}"
                    >
                        Reports
                    </a>

                    <a
                        href="{{ route('activity-logs.index') }}"
                        class="{{ request()->routeIs('activity-logs.*') ? 'active' : '' }}"
                    >
                        Activity
                    </a>

                @endauth

            </div>

            <div class="nav-account">

                @auth

                    <span class="nav-user">
                        {{ auth()->user()->name }}
                    </span>

                    <form
                        action="{{ route('logout') }}"
                        method="POST"
                        class="logout-form"
                    >
                        @csrf

                        <button type="submit" class="logout-button">
                            Logout
                        </button>
                    </form>

                @else

                    <a
                        href="{{ route('login') }}"
                        class="login-nav-button"
                        style="text-decoration:none;"
                    >
                        Login
                    </a>

                @endauth

            </div>

        </div>

    </nav>

    <main>
        @yield('content')
    </main>

    <footer>
        <p class="footer-title">
            Construction Project Issue & Progress Management System
        </p>

        <p class="footer-note">
            &copy; {{ date('Y') }} C-PIMS. Academic Demonstration System.
        </p>
    </footer>

    <script>
        const mobileMenuButton = document.getElementById('mobileMenuButton');
        const navRight = document.getElementById('navRight');

        mobileMenuButton.addEventListener('click', function () {
            const isOpen = navRight.classList.toggle('menu-open');

            mobileMenuButton.setAttribute(
                'aria-expanded',
                isOpen ? 'true' : 'false'
            );

            mobileMenuButton.textContent = isOpen ? '✕' : '☰';
        });
    </script>

    @stack('scripts')

</body>
</html>
