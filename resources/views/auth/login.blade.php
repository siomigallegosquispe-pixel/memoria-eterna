<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#F8F6F0">

    <title>Iniciar sesión | MEMORIA ETERNA</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --ivory: #F8F6F0;
            --beige: #E9E2D6;
            --olive: #747B60;
            --olive-dark: #555D45;
            --gold: #B7A17C;
            --text: #49483F;
            --muted: #89877D;
            --white: #FFFFFF;
            --error: #A64F4F;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            background: var(--ivory);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px 20px;
        }

        .login-container {
            width: 100%;
            max-width: 1100px;
            min-height: 650px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: var(--white);
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 20px 65px rgba(65, 61, 48, 0.10);
            animation: appear 0.8s ease;
        }

        .brand-panel {
            position: relative;
            background: var(--beige);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 55px 48px;
            overflow: hidden;
        }

        .brand-panel::before,
        .brand-panel::after {
            content: "";
            position: absolute;
            border: 1px solid rgba(116, 123, 96, 0.16);
            border-radius: 50%;
            pointer-events: none;
        }

        .brand-panel::before {
            width: 420px;
            height: 420px;
            right: -190px;
            top: -150px;
        }

        .brand-panel::after {
            width: 330px;
            height: 330px;
            left: -180px;
            bottom: -150px;
        }

        .brand-content {
            position: relative;
            z-index: 1;
        }

        .brand-symbol {
            width: 55px;
            height: 55px;
            border: 1px solid var(--gold);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 25px;
        }

        .brand-symbol svg {
            width: 27px;
            height: 27px;
            stroke: var(--olive-dark);
            fill: none;
            stroke-width: 1.3;
        }

        .brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            letter-spacing: 3px;
            font-weight: 500;
            color: var(--olive-dark);
        }

        .brand-line {
            width: 55px;
            height: 2px;
            background: var(--gold);
            margin: 24px 0;
        }

        .brand-message {
            max-width: 390px;
            font-family: 'Playfair Display', serif;
            font-size: clamp(29px, 3vw, 39px);
            line-height: 1.35;
            font-weight: 400;
            color: var(--text);
        }

        .brand-description {
            margin-top: 22px;
            max-width: 330px;
            font-size: 14px;
            line-height: 1.9;
            color: #77766B;
        }

        .brand-footer {
            position: relative;
            z-index: 1;
            font-size: 11px;
            letter-spacing: 1.5px;
            color: #77766B;
            text-transform: uppercase;
        }

        .form-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 65px 60px;
            background: var(--white);
        }

        .form-content {
            width: 100%;
            max-width: 370px;
        }

        .welcome-label {
            color: var(--gold);
            text-transform: uppercase;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
            margin-bottom: 15px;
        }

        .form-title {
            font-family: 'Playfair Display', serif;
            font-size: 35px;
            font-weight: 500;
            color: var(--text);
            margin-bottom: 12px;
        }

        .form-subtitle {
            font-size: 13px;
            color: var(--muted);
            line-height: 1.8;
            margin-bottom: 38px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: var(--text);
            margin-bottom: 10px;
        }

        .input-wrapper {
            position: relative;
        }

        .form-input {
            width: 100%;
            height: 52px;
            border: 1px solid #E5E2D9;
            border-radius: 7px;
            padding: 0 15px;
            background: #FDFCF9;
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            outline: none;
            transition: 0.25s ease;
        }

        .form-input:focus {
            border-color: var(--olive);
            background: var(--white);
            box-shadow: 0 0 0 3px rgba(116, 123, 96, 0.08);
        }

        .form-input::placeholder {
            color: #B3B0A6;
        }

        .password-input {
            padding-right: 75px;
        }

        .toggle-password {
            position: absolute;
            right: 13px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: var(--olive);
            font-family: 'DM Sans', sans-serif;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
        }

        .remember-row {
            display: flex;
            align-items: center;
            gap: 9px;
            margin: 5px 0 28px;
        }

        .remember-row input {
            width: 15px;
            height: 15px;
            accent-color: var(--olive);
            cursor: pointer;
        }

        .remember-row label {
            font-size: 12px;
            color: var(--muted);
            cursor: pointer;
        }

        .login-button {
            width: 100%;
            height: 53px;
            border: none;
            border-radius: 7px;
            background: var(--olive);
            color: var(--white);
            font-family: 'DM Sans', sans-serif;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 2px;
            cursor: pointer;
            transition: 0.3s ease;
        }

        .login-button:hover {
            background: var(--olive-dark);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(85, 93, 69, 0.17);
        }

        .error-message {
            color: var(--error);
            font-size: 11px;
            margin-top: 7px;
        }

        .general-error {
            padding: 12px 14px;
            border-radius: 6px;
            background: #FBF1F0;
            color: var(--error);
            font-size: 12px;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .form-footer {
            margin-top: 35px;
            padding-top: 22px;
            border-top: 1px solid #EEECE5;
            text-align: center;
            font-size: 11px;
            line-height: 1.8;
            color: #A19E93;
        }

        .form-footer span {
            color: var(--olive);
            font-weight: 600;
        }

        @keyframes appear {
            from {
                opacity: 0;
                transform: translateY(12px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 800px) {
            .login-container {
                grid-template-columns: 1fr;
                max-width: 480px;
            }

            .brand-panel {
                min-height: 300px;
                padding: 35px;
            }

            .brand-message {
                font-size: 28px;
            }

            .brand-description {
                margin-top: 12px;
            }

            .brand-footer {
                margin-top: 35px;
            }

            .form-panel {
                padding: 45px 35px;
            }
        }

        @media (max-width: 420px) {
            body {
                padding: 15px;
            }

            .brand-panel {
                padding: 28px;
            }

            .brand-name {
                font-size: 26px;
            }

            .form-panel {
                padding: 40px 25px;
            }

            .form-title {
                font-size: 30px;
            }
        }
    </style>
</head>

<body>

    <main class="login-container">

        <!-- PANEL DE IDENTIDAD -->
        <section class="brand-panel">

            <div class="brand-content">

                <div class="brand-symbol">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 20.5s-8-4.5-8-10.2a4.3 4.3 0 0 1 8-2.1 4.3 4.3 0 0 1 8 2.1c0 5.7-8 10.2-8 10.2z"/>
                        <path d="M12 5.5V2.8"/>
                    </svg>
                </div>

                <h1 class="brand-name">MEMORIA ETERNA</h1>

                <div class="brand-line"></div>

                <h2 class="brand-message">
                    Porque el amor permanece más allá del tiempo.
                </h2>

                <p class="brand-description">
                    Un espacio creado para conservar historias,
                    compartir recuerdos y mantener vivo el legado
                    de quienes siempre ocuparán un lugar especial
                    en nuestros corazones.
                </p>

            </div>

            <div class="brand-footer">
                Un legado que permanece para siempre
            </div>

        </section>

        <!-- PANEL DE INICIO DE SESIÓN -->
        <section class="form-panel">

            <div class="form-content">

                <p class="welcome-label">Tu espacio de recuerdos</p>

                <h2 class="form-title">Bienvenido</h2>

                <p class="form-subtitle">
                    Ingresa con tus datos para acceder a la plataforma
                    MEMORIA ETERNA.
                </p>

                @if ($errors->any())
                    <div class="general-error">
                        No fue posible iniciar sesión.
                        Verifica tus datos e inténtalo nuevamente.
                    </div>
                @endif

                <form method="POST" action="{{ url('/login') }}">
                    @csrf

                    <div class="form-group">
                        <label for="email">Correo electrónico</label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-input"
                            placeholder="Ingresa tu correo electrónico"
                            value="{{ old('email') }}"
                            autocomplete="username"
                            required
                            autofocus
                        >

                        @error('email')
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password">Contraseña</label>

                        <div class="input-wrapper">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-input password-input"
                                placeholder="Ingresa tu contraseña"
                                autocomplete="current-password"
                                required
                            >

                            <button
                                type="button"
                                class="toggle-password"
                                id="togglePassword"
                                aria-label="Mostrar contraseña"
                                aria-pressed="false"
                            >
                                Mostrar
                            </button>
                        </div>

                        @error('password')
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="remember-row">
                        <input
                            type="checkbox"
                            id="remember"
                            name="remember"
                            value="1"
                        >

                        <label for="remember">
                            Mantener mi sesión iniciada
                        </label>
                    </div>

                    <button type="submit" class="login-button">
                        INGRESAR
                    </button>

                </form>

                <div class="form-footer">
                    MEMORIA ETERNA<br>
                    <span>Un recuerdo que nunca desaparece.</span>
                </div>

            </div>

        </section>

    </main>

    <script>
        const passwordInput = document.getElementById('password');
        const togglePassword = document.getElementById('togglePassword');

        togglePassword.addEventListener('click', function () {
            const isPassword = passwordInput.type === 'password';

            passwordInput.type = isPassword ? 'text' : 'password';
            togglePassword.textContent = isPassword ? 'Ocultar' : 'Mostrar';

            togglePassword.setAttribute(
                'aria-label',
                isPassword ? 'Ocultar contraseña' : 'Mostrar contraseña'
            );

            togglePassword.setAttribute(
                'aria-pressed',
                isPassword ? 'true' : 'false'
            );
        });
    </script>

</body>
</html>
