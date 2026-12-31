<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Akij Jute Shop</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root { --brand: #1f4d36; --brand-dark: #143524; --gold: #d9b45b; --line: #e6e9e4; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f4f6f3; color: #1d2a22; }
        a { text-decoration: none; color: var(--brand); transition: .2s; }
        a:hover { color: #9a7620; }

        .topbar { background: var(--brand); box-shadow: 0 4px 18px rgba(20, 53, 36, .18); }
        .topbar .brand { color: #fff; font-weight: 700; font-size: 1.25rem; }
        .topbar .item { color: #e4eee8; padding: 7px 14px; border-radius: 30px; font-weight: 500; }
        .topbar .item:hover { background: rgba(255, 255, 255, .14); color: #fff; }

        .box, .table { background: #fff; border-radius: 14px; box-shadow: 0 3px 16px rgba(29, 42, 34, .07); }
        .table { overflow: hidden; }
        .table > :not(caption) > * > * { padding: 14px 18px; border-color: var(--line); }
        .table th { background: #eef2ec; font-weight: 600; }
        .table tr:hover td { background: #f8faf6; }

        .btn { border-radius: 9px; font-weight: 600; transition: .2s; }
        .btn-dark { --bs-btn-bg: var(--brand); --bs-btn-border-color: var(--brand);
                    --bs-btn-hover-bg: var(--brand-dark); --bs-btn-hover-border-color: var(--brand-dark); }
        .btn:hover { transform: translateY(-1px); }
        .form-control, .form-select { border-radius: 9px; border-color: var(--line); }

        .product { transition: .25s; }
        .product:hover { transform: translateY(-5px); box-shadow: 0 14px 30px rgba(29, 42, 34, .14); }
        .pic { width: 100%; aspect-ratio: 4 / 3; object-fit: contain; background: #fff; border-radius: 10px;
               display: grid; place-items: center; font-size: 2.5rem; color: #8a7650; }
        .price { color: var(--brand); font-weight: 700; }
        .hero { background: linear-gradient(120deg, var(--brand-dark), var(--brand)); color: #fff; border-radius: 16px; }

        .side a { display: block; padding: 11px 14px; border-radius: 9px; color: #46564c; font-weight: 500; }
        .side a:hover { background: #eef2ec; color: var(--brand); }
        .side a.active { background: var(--brand); color: #fff; }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">
    <nav class="topbar py-3 mb-4">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
            <a class="brand" href="/"><i class="bi bi-bag-heart me-2"></i>Akij Jute Shop</a>
            <div class="d-flex flex-wrap gap-1 align-items-center">
                <a class="item" href="/cart">
                    Cart
                    <span class="badge rounded-pill text-bg-warning" id="count">{{ array_sum(session('cart', [])) }}</span>
                </a>
                @auth
                    <a class="item" href="/my-orders">My orders</a>
                    @can('admin')
                        <a class="item" href="/admin">Admin</a>
                    @endcan
                    <form method="post" action="/logout">
                        @csrf
                        <button class="btn btn-sm btn-outline-light ms-2">Log out</button>
                    </form>
                @else
                    <a class="btn btn-sm btn-warning ms-2" href="/login">Log in</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="container pb-5 flex-grow-1">
        @if (session('ok'))
            <div class="alert alert-success">{{ session('ok') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif
        @yield('body')
    </main>

    @unless (request()->is('login', 'register'))
        @include('footer')
    @endunless

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    @stack('js')
</body>
</html>
