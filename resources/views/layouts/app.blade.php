<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'متجري')</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #111827;
            --text: #1f2937;
            --muted: #6b7280;
            --border: #e5e7eb;
            --background: #f8fafc;
            --white: #ffffff;
        }

        body {
            font-family: "Segoe UI", Tahoma, Arial, sans-serif;
            background: var(--background);
            color: var(--text);
            line-height: 1.6;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button {
            font-family: inherit;
            border: none;
            cursor: pointer;
        }

        .container {
            width: min(1200px, calc(100% - 40px));
            margin: 0 auto;
        }


        /* =========================
           NAVBAR
        ========================= */

        .navbar {
            background: var(--white);
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar-inner {
            min-height: 76px;

            display: flex;
            align-items: center;
            justify-content: space-between;

            gap: 30px;
        }


        /* Logo */

        .logo {
            flex-shrink: 0;

            font-size: 23px;
            font-weight: 700;
            letter-spacing: -0.5px;

            color: var(--primary);
        }


        /* Navigation */

        .nav-links {
            display: flex;
            align-items: center;
            justify-content: center;

            gap: 30px;

            flex: 1;
        }

        .nav-links a {
            position: relative;

            color: #4b5563;

            font-size: 15px;
            font-weight: 500;

            white-space: nowrap;

            transition: color 0.2s ease;
        }

        .nav-links a:hover {
            color: var(--primary);
        }

        .nav-links a::after {
            content: "";

            position: absolute;

            right: 0;
            bottom: -8px;

            width: 0;
            height: 2px;

            background: var(--primary);

            transition: width 0.2s ease;
        }

        .nav-links a:hover::after {
            width: 100%;
        }


        /* Actions */

        .nav-actions {
            display: flex;
            align-items: center;

            gap: 9px;

            flex-shrink: 0;
        }


        .nav-action {
            position: relative;

            width: 42px;
            height: 42px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 10px;

            background: #f3f4f6;

            color: var(--text);

            font-size: 18px;

            transition: all 0.2s ease;
        }

        .nav-action:hover {
            background: #e5e7eb;
            transform: translateY(-1px);
        }


        /* Badge */

        .badge {
            position: absolute;

            top: -4px;
            right: -4px;

            min-width: 18px;
            height: 18px;

            padding: 0 4px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 50%;

            background: var(--primary);
            color: white;

            font-size: 10px;
            font-weight: 600;
        }


        /* Login */

        .login-btn {
            padding: 10px 17px;

            border-radius: 9px;

            background: var(--primary);
            color: white;

            font-size: 14px;
            font-weight: 600;

            white-space: nowrap;

            transition: 0.2s ease;
        }

        .login-btn:hover {
            opacity: 0.9;
            transform: translateY(-1px);
        }


        /* Mobile menu button */

        .menu-btn {
            display: none;

            width: 42px;
            height: 42px;

            align-items: center;
            justify-content: center;

            border-radius: 10px;

            background: #f3f4f6;

            font-size: 20px;
        }


        /* =========================
           MAIN
        ========================= */

        main {
            min-height: calc(100vh - 150px);

            /* padding: 45px 0; */
        }


        /* =========================
           FOOTER
        ========================= */

        footer {
            margin-top: 60px;

            padding: 35px 0;

            background: var(--primary);

            color: white;
        }

        footer p {
            text-align: center;

            color: #cbd5e1;

            font-size: 14px;
        }


        /* =========================
           TABLET
        ========================= */

        @media (max-width: 950px) {

            .navbar-inner {
                gap: 15px;
            }

            .nav-links {
                gap: 18px;
            }

            .nav-links a {
                font-size: 14px;
            }

            .login-btn {
                padding: 9px 13px;
            }
        }


        /* =========================
           MOBILE
        ========================= */

        @media (max-width: 760px) {

            .container {
                width: min(100% - 28px, 600px);
            }

            .navbar-inner {
                min-height: 68px;

                gap: 8px;
            }

            .logo {
                font-size: 21px;
            }

            /* نخلي زر القائمة يظهر */

            .menu-btn {
                display: flex;
            }

            /* الروابط تتحول لقائمة منسدلة */

            .nav-links {
                display: none;

                position: absolute;

                top: 68px;
                right: 14px;
                left: 14px;

                padding: 15px;

                flex-direction: column;
                align-items: stretch;

                gap: 4px;

                background: white;

                border: 1px solid var(--border);
                border-radius: 14px;

                box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
            }

            .nav-links.active {
                display: flex;
            }

            .nav-links a {
                padding: 12px;

                border-radius: 8px;

                font-size: 15px;
            }

            .nav-links a:hover {
                background: #f3f4f6;
            }

            .nav-links a::after {
                display: none;
            }

            .nav-actions {
                margin-right: auto;
            }

            .nav-action {
                width: 38px;
                height: 38px;

                font-size: 16px;
            }

            .login-btn {
                display: none;
            }
        }


        /* =========================
           SMALL MOBILE
        ========================= */

        @media (max-width: 430px) {

            .container {
                width: calc(100% - 20px);
            }

            .logo {
                font-size: 19px;
            }

            .nav-action {
                width: 36px;
                height: 36px;
            }

            .menu-btn {
                width: 36px;
                height: 36px;
            }
        }

    </style>
</head>


<body>

    <header class="navbar">

        <div class="container navbar-inner">

            <!-- Logo -->

            <a href="/" class="logo">
                متجري
            </a>


            <!-- Navigation -->

            <nav class="nav-links" id="navLinks">

                <a href="/">
                    الرئيسية
                </a>

                <a href="/products">
                    المنتجات
                </a>

                <a href="/categories">
                    التصنيفات
                </a>

                <a href="#">
                    العروض
                </a>

            </nav>


            <!-- Actions -->

            <div class="nav-actions">

                <a href="/favorites" class="nav-action" title="المفضلة">
                    ♡
                    <span class="badge">0</span>
                </a>

                <a href="/cart" class="nav-action" title="السلة">
                    🛒
                    <span class="badge">0</span>
                </a>

                <a href="/profile" class="nav-action" title="الحساب">
                    👤
                </a>

                <a href="/login" class="login-btn">
                    تسجيل الدخول
                </a>

                <button class="menu-btn" id="menuBtn">
                    ☰
                </button>

            </div>

        </div>

    </header>


    <main>

        @yield('content')

    </main>


    <footer>

        <div class="container">

            <p>
                © {{ date('Y') }} متجري - جميع الحقوق محفوظة
            </p>

        </div>

    </footer>


    <script>

        const menuBtn = document.getElementById("menuBtn");
        const navLinks = document.getElementById("navLinks");

        menuBtn.addEventListener("click", function () {

            navLinks.classList.toggle("active");

        });

    </script>

</body>

</html>