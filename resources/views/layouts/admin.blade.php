<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Administración') | MEMORIA ETERNA</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --olive: #78816A;
            --olive-dark: #626B55;
            --cream: #F8F6F1;
            --beige: #EAE2D6;
            --gold: #B69B70;
            --ink: #393832;
            --muted: #89877E;
            --white: #FFFFFF;
            --sidebar: #41483B;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--cream);
            color: var(--ink);
        }

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: 255px;
            height: 100vh;
            overflow-y: auto;
            background: var(--sidebar);
            color: white;
            padding: 27px 18px;
            display: flex;
            flex-direction: column;
            z-index: 10;
        }

        .brand {
            text-align: center;
            padding: 10px 0 27px;
            border-bottom: 1px solid rgba(255,255,255,.14);
        }

        .brand-symbol {
            color: #D3BD96;
            font-size: 29px;
            margin-bottom: 9px;
        }

        .brand h1 {
            font-family: 'Playfair Display', serif;
            font-size: 21px;
            font-weight: 600;
            letter-spacing: 1.5px;
        }

        .brand p {
            color: #D0C9B9;
            font-size: 9px;
            letter-spacing: 1.6px;
            margin-top: 7px;
        }

        .menu-title {
            color: #B9BBAE;
            font-size: 10px;
            letter-spacing: 1.5px;
            margin: 27px 12px 12px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 13px;
            color: #E5E5DC;
            text-decoration: none;
            border-radius: 7px;
            font-size: 12px;
            margin-bottom: 5px;
            transition: .2s;
        }

        .menu a:hover,
        .menu a.active {
            background: var(--olive);
            color: white;
        }

        .menu-icon {
            width: 20px;
            text-align: center;
            color: #D3BD96;
            font-size: 16px;
        }

        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid rgba(255,255,255,.14);
            padding-top: 17px;
        }

        .sidebar-bottom p {
            color: #C9C9BF;
            font-size: 10px;
            line-height: 1.6;
            margin-bottom: 12px;
        }

        .logout-button {
            width: 100%;
            border: 1px solid rgba(255,255,255,.25);
            background: transparent;
            color: white;
            padding: 11px;
            border-radius: 7px;
            cursor: pointer;
            font-family: inherit;
        }

        .logout-button:hover {
            background: rgba(255,255,255,.1);
        }

        .main {
            margin-left: 255px;
            min-height: 100vh;
            padding: 30px 38px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding-bottom: 22px;
            border-bottom: 1px solid var(--beige);
        }

        .topbar small {
            color: var(--muted);
            font-size: 11px;
        }

        .topbar h2 {
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            font-weight: 500;
            margin-top: 5px;
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--beige);
            color: var(--olive-dark);
            display: grid;
            place-items: center;
            font-weight: 700;
        }

        .admin-profile strong {
            display: block;
            font-size: 11px;
        }

        .admin-profile span {
            color: var(--muted);
            font-size: 10px;
        }

        .page-content {
            padding-top: 28px;
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        .page-heading h3 {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            font-weight: 500;
        }

        .page-heading p {
            color: var(--muted);
            font-size: 12px;
            margin-top: 6px;
        }

        .btn {
            display: inline-block;
            border: none;
            border-radius: 7px;
            padding: 11px 17px;
            background: var(--olive);
            color: white;
            text-decoration: none;
            font-family: inherit;
            font-size: 12px;
            cursor: pointer;
            transition: .2s;
        }

        .btn:hover {
            background: var(--olive-dark);
        }

        .btn-secondary {
            background: #EEEAE1;
            color: var(--ink);
        }

        .btn-secondary:hover {
            background: var(--beige);
        }

        .panel {
            background: white;
            border: 1px solid #EEE9DF;
            border-radius: 10px;
            padding: 23px;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 7px;
            margin-bottom: 18px;
            font-size: 12px;
        }

        .alert-success {
            background: #EDF3E9;
            color: #4D6844;
            border: 1px solid #D5E5CF;
        }

        .alert-error {
            background: #F9ECE9;
            color: #984E42;
            border: 1px solid #EBD3CE;
        }

        .footer {
            text-align: center;
            color: var(--muted);
            font-size: 10px;
            margin-top: 35px;
            padding-bottom: 15px;
        }

        @media (max-width: 750px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
                min-height: auto;
            }

            .sidebar-bottom {
                margin-top: 18px;
            }

            .main {
                margin-left: 0;
                padding: 23px 16px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

<aside class="sidebar">

    <div class="brand">
        <div class="brand-symbol">✧</div>
        <h1>MEMORIA ETERNA</h1>
        <p>UN RECUERDO QUE PERMANECE</p>
    </div>

    <p class="menu-title">MENÚ PRINCIPAL</p>

    <nav class="menu">

        <a href="{{ route('admin.dashboard') }}"
           class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <span class="menu-icon">⌂</span>
            Panel principal
        </a>

        <a href="{{ route('admin.fallecidos.index') }}"
           class="{{ request()->routeIs('admin.fallecidos.*') ? 'active' : '' }}">
            <span class="menu-icon">♧</span>
            Fallecidos
        </a>

        <a href="{{ route('admin.familiares.index') }}"
           class="{{ request()->routeIs('admin.familiares.*') ? 'active' : '' }}">
            <span class="menu-icon">♙</span>
            Familiares
        </a>

        <a href="{{ route('admin.recuerdos.index') }}"
           class="{{ request()->routeIs('admin.recuerdos.*') ? 'active' : '' }}">
            <span class="menu-icon">▧</span>
            Recuerdos fotográficos
        </a>

        <a href="{{ route('admin.testimonios.index') }}"
           class="{{ request()->routeIs('admin.testimonios.*') ? 'active' : '' }}">
            <span class="menu-icon">❞</span>
            Testimonios
        </a>

    </nav>

    <div class="sidebar-bottom">
        <p>Administración de memoriales digitales y conservación de recuerdos.</p>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-button">
                Cerrar sesión
            </button>
        </form>
    </div>

</aside>

<main class="main">

    <header class="topbar">
        <div>
            <small>MEMORIA ETERNA / ADMINISTRACIÓN</small>
            <h2>@yield('page-title', 'Administración')</h2>
        </div>

        <div class="admin-profile">
            <div class="avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div>
                <strong>{{ auth()->user()->name }}</strong>
                <span>Administrador</span>
            </div>
        </div>
    </header>

    <section class="page-content">

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error">
                <strong>Por favor, revisa los siguientes datos:</strong>
                <ul style="margin: 8px 0 0 18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')

    </section>

    <footer class="footer">
        MEMORIA ETERNA · Plataforma de memoriales digitales
    </footer>

</main>

@stack('scripts')

</body>
</html>
