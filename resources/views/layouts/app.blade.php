<!DOCTYPE html>
<html>
<head>
    <title>Company Website</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body { font-family: Arial; margin: 0; padding: 20px; background: #0f172a;
                color: white;}
        nav { background: #333; padding: 10px; }
        nav a { color: white; margin: 10px; text-decoration: none; }
        .container { padding: 20px; }

        h1, h2, h3 { margin: 10px 0; }
        p { line-height: 1.6; }
        section {
            margin-bottom: 20px;
        }
    </style>
</head>

<body>

<nav style="background:#0f172a; padding:15px 30px; display:flex; justify-content:space-between; align-items:center;">
    <div style="color:white; font-weight:bold;">Aradea Website Portofolio </div>

    <div>
        <a href="/" style="color:white; margin:10px;">Home</a>
        <a href="/about" style="color:white; margin:10px;">About</a>
        <a href="/services" style="color:white; margin:10px;">Services</a>
        <a href="/contact" style="color:white; margin:10px;">Contact</a>

        @auth
        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
            @csrf
            <button style="color:red; background:none; border:none; margin:10px; cursor:pointer;">
                Logout
            </button>
        </form>
        @else
            <a href="/login" style="color:white; margin:10px;">Login</a>
        @endauth
    </div>
</nav>

<div class="container">
    @yield('content')
</div>
@stack('scripts')
</body>
</html>
