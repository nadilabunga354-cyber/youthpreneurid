<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>YouthpreneurID</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: #f9fafb;
        }

        nav {
            background: linear-gradient(to right, #111827, #1f2937, #000000);
            padding: 16px 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
            color: white;
            text-decoration: none;
            letter-spacing: 1px;
        }

        .logo span {
            color: #f97316;
        }

        .menu {
            display: flex;
            gap: 25px;
            align-items: center;
        }

        .menu a {
            color: white;
            text-decoration: none;
            font-size: 16px;
            font-weight: 500;
            position: relative;
            padding-bottom: 4px;
        }

        .menu a::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 0%;
            height: 2px;
            background: #f97316;
            transition: 0.3s ease;
        }

        .menu a:hover::after {
            width: 100%;
        }

        .btn {
            background: #f97316;
            padding: 10px 22px;
            border-radius: 999px;
            color: white !important;
            font-weight: bold;
            box-shadow: 0 10px 20px rgba(249,115,22,0.4);
            transition: 0.2s ease-in-out;
        }

        .btn:hover {
            background: #ea580c;
            transform: scale(1.05);
        }

        .container {
            padding: 40px;
            max-width: 1200px;
            margin: auto;
        }
    </style>
</head>
<body>

<nav>
    <a href="{{ route('home') }}" class="logo">
        Youthpreneur<span>ID</span>
    </a>

    <div class="menu">
        <a href="{{ route('home') }}">Home</a>
        <a href="{{ route('about') }}">About</a>
        <a href="{{ route('visimisi') }}">Visi & Misi</a>
        <a href="{{ route('posts.index') }}" class="btn">Layanan</a>
    </div>
</nav>

<div class="container">
    @yield('content')
</div>

</body>
</html>
