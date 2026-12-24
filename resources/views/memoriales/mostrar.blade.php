<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Memorial de {{ $fallecido->nombres }} {{ $fallecido->apellidos }} | MEMORIA ETERNA</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=Playfair+Display:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #F8F6F1;
            color: #393832;
            font-family: 'DM Sans', sans-serif;
        }

        .topbar {
            background: #41483B;
            color: white;
            text-align: center;
            padding: 22px 15px;
        }

        .brand {
            font-family: 'Playfair Display', serif;
            font-size: 23px;
            letter-spacing: 3px;
        }

        .brand-subtitle {
            font-size: 9px;
            letter-spacing: 3px;
            margin-top: 7px;
            color: #D8D0C1;
        }

        .memorial-container {
            max-width: 850px;
            margin: 45px auto;
            padding: 0 20px;
        }

        .memorial-card {
            background: white;
            border: 1px solid #EEE9DF;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 10px 35px rgba(57, 56, 50, 0.05);
        }

        .memorial-cover {
            height: 115px;
            background: linear-gradient(135deg, #78816A, #626B55);
        }

        .profile {
            text-align: center;
            padding: 0 30px 35px;
            margin-top: -65px;
        }

        .portrait {
            width: 135px;
            height: 135px;
            border-radius: 50%;
            object-fit: cover;
            border: 6px solid white;
            background: #EAE2D6;
        }

        .portrait-placeholder {
            width: 135px;
            height: 135px;
            border-radius: 50%;
            border: 6px solid white;
            background: #EAE2D6;
            display: inline-grid;
            place-items: center;
            color: #626B55;
            font-family: 'Playfair Display', serif;
            font-size: 45px;
        }

        .memorial-label {
            margin-top: 18px;
            color: #B69B70;
            text-transform: uppercase;
            letter-spacing: 3px;
            font-size: 10px;
            font-weight: 600;
        }

        h1 {
            font-family: 'Playfair Display', serif;
            font-size: 35px;
            font-weight: 500;
            margin-top: 10px;
        }

        .dates {
            color: #89877E;
            font-size: 13px;
            margin-top: 13px;
        }

        .separator {
            width: 55px;
            height: 2px;
            background: #B69B70;
            margin: 25px auto;
        }

        .biography {
            padding: 0 45px 35px;
            text-align: center;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            font-weight: 500;
            margin-bottom: 15px;
        }

        .biography p {
            color: #77756D;
            font-size: 14px;
            line-height: 1.9;
            white-space: pre-line;
        }

        .location {
            margin: 0 35px 35px;
            padding: 20px;
            background: #F8F6F1;
            border-radius: 9px;
            text-align: center;
        }

        .location h2 {
            font-family: 'Playfair Display', serif;
            font-size: 18px;
            margin-bottom: 12px;
        }

        .location p {
            color: #77756D;
            font-size: 12px;
            line-height: 1.8;
        }

        .memorial-footer {
            border-top: 1px solid #EEE9DF;
            padding: 25px;
            text-align: center;
        }

        .memorial-footer p {
            color: #89877E;
            font-size: 11px;
            line-height: 1.8;
        }

        .footer-brand {
            color: #626B55;
            font-family: 'Playfair Display', serif;
            letter-spacing: 2px;
            font-size: 14px;
            margin-top: 10px;
        }

        @media(max-width: 600px) {
            .memorial-container {
                margin: 25px auto;
                padding: 0 12px;
            }

            h1 {
                font-size: 27px;
            }

            .biography {
                padding: 0 22px 30px;
            }

            .location {
                margin: 0 18px 25px;
            }
        }
    </style>
</head>

<body>

    <header class="topbar">
        <div class="brand">MEMORIA ETERNA</div>
        <div class="brand-subtitle">HOMENAJE · RECUERDO · LEGADO</div>
    </header>

    <main class="memorial-container">

        <article class="memorial-card">

            <div class="memorial-cover"></div>

            <section class="profile">

                @if($fallecido->fotografia)
                    <img
                        src="{{ asset('storage/' . $fallecido->fotografia) }}"
                        alt="Fotografía de {{ $fallecido->nombres }}"
                        class="portrait"
                    >
                @else
                    <div class="portrait-placeholder">
                        {{ strtoupper(substr($fallecido->nombres, 0, 1)) }}
                    </div>
                @endif

                <div class="memorial-label">En memoria de</div>

                <h1>
                    {{ $fallecido->nombres }}
                    {{ $fallecido->apellidos }}
                </h1>

                <div class="dates">
                    @if($fallecido->fecha_nacimiento)
                        {{ $fallecido->fecha_nacimiento->format('d/m/Y') }}
                    @else
                        Fecha de nacimiento no registrada
                    @endif

                    &nbsp; — &nbsp;

                    {{ $fallecido->fecha_fallecimiento->format('d/m/Y') }}
                </div>

                <div class="separator"></div>

            </section>

            @if($fallecido->biografia)
                <section class="biography">
                    <h2 class="section-title">Su historia</h2>
                    <p>{{ $fallecido->biografia }}</p>
                </section>
            @endif

            <section class="location">
                <h2>Lugar de descanso</h2>

                <p>
                    Sector: {{ $fallecido->sector ?? 'No registrado' }}<br>
                    Pabellón: {{ $fallecido->pabellon ?? 'No registrado' }}<br>
                    Fila: {{ $fallecido->fila ?? 'No registrada' }}<br>
                    Número de nicho: {{ $fallecido->numero_nicho ?? 'No registrado' }}
                </p>
            </section>

            <footer class="memorial-footer">
                <p>
                    Su recuerdo permanece vivo en quienes tuvieron
                    el privilegio de conocerle y amarle.
                </p>

                <div class="footer-brand">MEMORIA ETERNA</div>
            </footer>

        </article>

    </main>

</body>
</html>
