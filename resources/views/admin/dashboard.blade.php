<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel administrativo | MEMORIA ETERNA</title>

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
            width: 260px;
            height: 100vh;
            background: #41483B;
            color: white;
            padding: 30px 20px;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
        }

        .brand {
            text-align: center;
            padding: 10px 0 32px;
            border-bottom: 1px solid rgba(255,255,255,.14);
        }

        .brand-symbol {
            color: #D3BD96;
            font-size: 30px;
            margin-bottom: 10px;
        }

        .brand h1 {
            font-family: 'Playfair Display', serif;
            font-size: 23px;
            font-weight: 600;
            letter-spacing: 2px;
        }

        .brand p {
            color: #D0C9B9;
            font-size: 9px;
            letter-spacing: 2px;
            margin-top: 8px;
        }

        .menu-title {
            color: #B9BBAE;
            font-size: 10px;
            letter-spacing: 1.5px;
            margin: 30px 12px 14px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 14px;
            color: #E5E5DC;
            text-decoration: none;
            border-radius: 8px;
            font-size: 13px;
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
            padding-top: 18px;
        }

        .sidebar-bottom p {
            color: #C9C9BF;
            font-size: 11px;
            line-height: 1.6;
            margin-bottom: 13px;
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
            margin-left: 260px;
            min-height: 100vh;
            padding: 35px 42px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 25px;
            border-bottom: 1px solid var(--beige);
            gap: 20px;
        }

        .topbar small {
            color: var(--muted);
            font-size: 12px;
        }

        .topbar h2 {
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            font-weight: 500;
            margin-top: 5px;
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: var(--beige);
            color: var(--olive-dark);
            display: grid;
            place-items: center;
            font-weight: 700;
        }

        .admin-profile strong {
            display: block;
            font-size: 12px;
        }

        .admin-profile span {
            color: var(--muted);
            font-size: 11px;
        }

        .welcome {
            margin: 35px 0 28px;
        }

        .welcome h3 {
            font-family: 'Playfair Display', serif;
            font-size: 31px;
            font-weight: 500;
            margin-bottom: 9px;
        }

        .welcome p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.7;
        }

        .welcome strong {
            color: var(--olive-dark);
        }

        .section-heading {
            font-size: 15px;
            font-weight: 600;
            margin-bottom: 16px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 17px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: white;
            padding: 22px 19px;
            border: 1px solid #EEE9DF;
            border-radius: 11px;
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .stat-icon {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            background: #F0EFE8;
            border-radius: 9px;
            color: var(--olive-dark);
            font-size: 17px;
        }

        .stat-card h4 {
            font-size: 25px;
            font-weight: 600;
        }

        .stat-card p {
            color: var(--muted);
            font-size: 11px;
            margin-top: 5px;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 1.4fr 1fr;
            gap: 20px;
        }

        .panel {
            background: white;
            border: 1px solid #EEE9DF;
            border-radius: 11px;
            padding: 24px;
        }

        .panel h4 {
            font-size: 14px;
            margin-bottom: 8px;
        }

        .panel-description {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.6;
            margin-bottom: 22px;
        }

        .actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .action {
            display: block;
            padding: 17px 14px;
            border: 1px solid var(--beige);
            border-radius: 9px;
            text-decoration: none;
            color: var(--ink);
            transition: .2s;
        }

        .action:hover {
            border-color: var(--olive);
            background: #F8F8F3;
            transform: translateY(-2px);
        }

        .action span {
            display: block;
            color: var(--olive);
            font-size: 19px;
            margin-bottom: 10px;
        }

        .action strong {
            display: block;
            font-size: 12px;
            margin-bottom: 5px;
        }

        .action small {
            color: var(--muted);
            font-size: 10px;
        }

        .notice {
            background: #F5F2EA;
            border-left: 3px solid var(--gold);
            border-radius: 5px;
            padding: 17px;
            margin-top: 18px;
        }

        .notice strong {
            font-size: 12px;
        }

        .notice p {
            font-size: 11px;
            color: #77756D;
            line-height: 1.7;
            margin-top: 6px;
        }

        .footer {
            margin-top: 35px;
            text-align: center;
            color: var(--muted);
            font-size: 10px;
        }

        @media (max-width: 1050px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .content-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 700px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .sidebar-bottom {
                margin-top: 20px;
            }

            .main {
                margin-left: 0;
                padding: 25px 18px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .welcome h3 {
                font-size: 25px;
            }

            .stats {
                grid-template-columns: 1fr 1fr;
                gap: 10px;
            }

            .stat-card {
                padding: 16px 12px;
            }

            .actions {
                grid-template-columns: 1fr;
            }
        }
    </style>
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

        <a href="{{ route('admin.dashboard') }}" class="active">
            <span class="menu-icon">⌂</span>
            Panel principal
        </a>

        <a href="{{ route('admin.fallecidos.index') }}">
            <span class="menu-icon">♧</span>
            Fallecidos
        </a>

        <a href="{{ route('admin.fallecidos.index') }}">
            <span class="menu-icon">♡</span>
            Memoriales digitales
        </a>

        <a href="{{ route('admin.dashboard') }}">
            <span class="menu-icon">♙</span>
            Familiares
        </a>

        <a href="{{ route('admin.dashboard') }}">
            <span class="menu-icon">◷</span>
            Autorizaciones
        </a>

        <a href="{{ route('admin.dashboard') }}">
            <span class="menu-icon">▤</span>
            Recuerdos y testimonios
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
            <h2>Panel principal</h2>
        </div>

        <div class="admin-profile">
            <div class="avatar">A</div>

            <div>
                <strong>{{ auth()->user()->name }}</strong>
                <span>Administrador</span>
            </div>
        </div>

    </header>

    <section class="welcome">

        <h3>Bienvenido a MEMORIA ETERNA</h3>

        <p>
            Este es tu espacio de administración.
            Desde aquí podrás gestionar los memoriales digitales,
            las cuentas familiares y las autorizaciones de publicación.
            <br>
            <strong>Porque los recuerdos merecen permanecer para siempre.</strong>
        </p>

    </section>

    <h3 class="section-heading">Resumen general</h3>

    <section class="stats">

        <article class="stat-card">
            <div class="stat-top">
                <div class="stat-icon">♧</div>
            </div>

            <h4>{{ $totalFallecidos }}</h4>
            <p>Personas fallecidas registradas</p>
        </article>

        <article class="stat-card">
            <div class="stat-top">
                <div class="stat-icon">♡</div>
            </div>

            <h4>0</h4>
            <p>Memoriales digitales creados</p>
        </article>

        <article class="stat-card">
            <div class="stat-top">
                <div class="stat-icon">♙</div>
            </div>

            <h4>{{ $totalFamiliares }}</h4>
            <p>Cuentas familiares activas</p>
        </article>

        <article class="stat-card">
            <div class="stat-top">
                <div class="stat-icon">◷</div>
            </div>

            <h4>0</h4>
            <p>Autorizaciones activas</p>
        </article>

    </section>

    <section class="content-grid">

        <div class="panel">

            <h4>Accesos de administración</h4>

            <p class="panel-description">
                Gestiona las principales funciones de la plataforma
                desde un solo lugar.
            </p>

            <div class="actions">

                <a href="{{ route('admin.fallecidos.create') }}" class="action">
                    <span>♧</span>
                    <strong>Registrar fallecido</strong>
                    <small>Crear un nuevo registro personal.</small>
                </a>

                <a href="{{ route('admin.fallecidos.index') }}" class="action">
                    <span>♡</span>
                    <strong>Gestionar memoriales</strong>
                    <small>Consultar los registros existentes.</small>
                </a>

                <a href="{{ route('admin.dashboard') }}" class="action">
                    <span>♙</span>
                    <strong>Gestionar familiares</strong>
                    <small>Próximamente: administrar cuentas.</small>
                </a>

                <a href="{{ route('admin.dashboard') }}" class="action">
                    <span>◷</span>
                    <strong>Dar autorización</strong>
                    <small>Próximamente: habilitar publicaciones.</small>
                </a>

            </div>

        </div>

        <div class="panel">

            <h4>Información importante</h4>

            <p class="panel-description">
                Consideraciones principales para la administración
                de MEMORIA ETERNA.
            </p>

            <div class="notice">

                <strong>Memoriales permanentes</strong>

                <p>
                    Cada persona fallecida tendrá un memorial digital
                    y un código QR único que permanecerá sin cambios.
                </p>

            </div>

            <div class="notice">

                <strong>Autorizaciones de publicación</strong>

                <p>
                    Los familiares podrán compartir nuevos recuerdos
                    cuando el administrador les conceda autorización.
                </p>

            </div>

        </div>

    </section>

    <footer class="footer">
        MEMORIA ETERNA · Plataforma de memoriales digitales
    </footer>

</main>

</body>
</html>
