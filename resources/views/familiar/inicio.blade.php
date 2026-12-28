<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espacio familiar | Memoria Eterna</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: #f5f2e9;
            color: #373b2c;
            font-family: 'DM Sans', sans-serif;
        }
        header {
            background: #424a35;
            color: #fff;
            padding: 25px 7%;
        }
        header h1 {
            margin: 0;
            font: 600 27px 'Playfair Display', serif;
            letter-spacing: 2px;
        }
        header p { margin: 5px 0 0; color: #e1dfd2; }
        main { max-width: 950px; margin: 40px auto; padding: 0 20px; }
        .panel {
            background: #fff;
            border: 1px solid #e8e3d7;
            border-radius: 14px;
            padding: 28px;
            margin-bottom: 22px;
            box-shadow: 0 5px 20px #343b2910;
        }
        h2 {
            font: 600 25px 'Playfair Display', serif;
            margin: 0 0 15px;
            color: #424a35;
        }
        h3 { color: #424a35; margin-top: 0; }
        .muted { color: #77796d; line-height: 1.7; }
        .status {
            background: #f1f0e7;
            border-left: 4px solid #858b61;
            padding: 17px;
            border-radius: 7px;
            margin-top: 18px;
        }
        .timer {
            font-size: 32px;
            font-weight: 700;
            color: #777e4d;
            margin-top: 8px;
        }
        label { display: block; font-weight: 600; margin: 17px 0 8px; }
        textarea, input[type="file"], input[type="text"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #d8d5c9;
            border-radius: 8px;
            font: inherit;
            background: #fff;
        }
        textarea { min-height: 145px; resize: vertical; }
        button, .button {
            display: inline-block;
            border: 0;
            border-radius: 8px;
            padding: 12px 20px;
            background: #555e40;
            color: white;
            font: 600 14px 'DM Sans', sans-serif;
            text-decoration: none;
            cursor: pointer;
            margin-top: 15px;
        }
        button:hover, .button:hover { background: #3e472e; }
        button:disabled {
            background: #a5a594;
            cursor: not-allowed;
        }
        .secondary { background: #777d5b; }
        .notice {
            padding: 14px 17px;
            border-radius: 8px;
            margin-bottom: 18px;
        }
        .success { background: #e7f1e4; color: #315b35; }
        .info { background: #f3efdc; color: #6b5b2c; }
        .error { background: #f8e7e5; color: #8a3730; }
        .error ul { margin-bottom: 0; }
        .limits { display: flex; gap: 15px; flex-wrap: wrap; margin-top: 15px; }
        .limit {
            background: #f5f3eb;
            border-radius: 8px;
            padding: 13px 17px;
            flex: 1;
            min-width: 180px;
        }
        footer { text-align: center; padding: 25px; color: #858477; }
        @media (max-width: 600px) {
            .panel { padding: 20px; }
            header { padding: 22px 20px; }
        }
    </style>
</head>
<body>

<header>
    <h1>MEMORIA ETERNA</h1>
    <p>Espacio privado para familiares</p>
</header>

<main>

    @if(session('success'))
        <div class="notice success">{{ session('success') }}</div>
    @endif

    @if(session('info'))
        <div class="notice info">{{ session('info') }}</div>
    @endif

    @if($errors->any())
        <div class="notice error">
            <strong>No se pudo completar la operación:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="panel">
        <h2>Bienvenido, {{ $familiar->name }}</h2>
        <p class="muted">
            Desde este espacio puedes compartir recuerdos y testimonios
            para el memorial de tu ser querido.
        </p>

        @if($fallecido)
            <div class="status">
                <strong>Memorial vinculado:</strong>
                <p style="margin-bottom:0; font-size:20px;">
                    {{ $fallecido->nombres }} {{ $fallecido->apellidos }}
                </p>
            </div>
        @else
            <div class="notice error">
                Tu cuenta todavía no tiene un memorial vinculado.
                Comunícate con el administrador.
            </div>
        @endif
    </section>

    <section class="panel">
        <h2>Autorización de publicación</h2>

        @if($autorizacion)
            <div class="status">
                <strong>Tu autorización está vigente.</strong>
                <p class="muted">
                    Puedes enviar un testimonio y hasta dos fotografías.
                    El plazo termina a las:
                    {{ $autorizacion->fecha_fin->format('d/m/Y H:i:s') }}
                </p>

                <div class="timer" id="temporizador">Calculando...</div>
                <p class="muted" id="mensaje-tiempo">
                    Tiempo disponible para enviar tus recuerdos.
                </p>
            </div>

            <div class="limits">
                <div class="limit">
                    <strong>Fotografías</strong>
                    <p>{{ $recuerdosUsados }} de 2 enviadas</p>
                </div>
                <div class="limit">
                    <strong>Testimonios</strong>
                    <p>{{ $testimoniosUsados }} de 1 enviado</p>
                </div>
            </div>
        @else
            <div class="status">
                <strong>No tienes una autorización vigente.</strong>
                <p class="muted">
                    Para compartir recuerdos, primero debes solicitar
                    autorización. El administrador revisará tu solicitud.
                    Si la aprueba, tendrás 30 minutos para enviar tu contenido.
                </p>
            </div>

            @if($fallecido)
                <form method="POST" action="{{ route('familiar.solicitud-publicacion', $fallecido) }}">
                    @csrf
                    <button type="submit">Solicitar autorización</button>
                </form>
            @endif
        @endif
    </section>

    @if($autorizacion && $fallecido)

        <section class="panel" id="formulario-testimonio">
            <h2>Compartir un testimonio</h2>
            <p class="muted">
                Escribe unas palabras, un recuerdo o un mensaje dedicado
                a tu ser querido.
            </p>

            @if($testimoniosUsados < 1)
                <form method="POST" action="{{ route('familiar.testimonio.publicar') }}">
                    @csrf

                    <label for="contenido">Tu testimonio</label>
                    <textarea
                        id="contenido"
                        name="contenido"
                        maxlength="5000"
                        minlength="5"
                        required
                        placeholder="Escribe aquí tu recuerdo..."
                    >{{ old('contenido') }}</textarea>

                    <button type="submit">Enviar testimonio</button>
                </form>
            @else
                <div class="notice info">
                    Ya enviaste un testimonio durante esta autorización.
                </div>
            @endif
        </section>

        <section class="panel" id="formulario-fotografia">
            <h2>Compartir fotografías</h2>
            <p class="muted">
                Puedes enviar hasta dos fotografías. Se aceptan archivos
                JPG, JPEG, PNG o WEBP de máximo 5 MB.
            </p>

            @if($recuerdosUsados < 2)
                <form method="POST"
                      action="{{ route('familiar.recuerdo.publicar') }}"
                      enctype="multipart/form-data">
                    @csrf

                    <label for="fotografia">Selecciona una fotografía</label>
                    <input
                        type="file"
                        id="fotografia"
                        name="fotografia"
                        accept=".jpg,.jpeg,.png,.webp"
                        required
                    >

                    <label for="descripcion">Descripción (opcional)</label>
                    <input
                        type="text"
                        id="descripcion"
                        name="descripcion"
                        maxlength="500"
                        value="{{ old('descripcion') }}"
                        placeholder="Describe brevemente este recuerdo"
                    >

                    <button type="submit">Enviar fotografía</button>
                </form>
            @else
                <div class="notice info">
                    Ya alcanzaste el límite de dos fotografías para esta autorización.
                </div>
            @endif
        </section>

        <p class="muted">
            Importante: los testimonios y fotografías enviados quedan
            pendientes de revisión. Solo aparecerán en el memorial público
            cuando el administrador los apruebe.
        </p>

    @endif

    @if($fallecido)
        <a class="button secondary"
           href="{{ route('memorial.mostrar', $fallecido->codigo_memorial) }}">
            Volver al memorial
        </a>
    @endif

</main>

<footer>
    MEMORIA ETERNA · Un recuerdo que permanece
</footer>

@if($autorizacion)
<script>
    const fechaFin = {{ $autorizacion->fecha_fin->timestamp * 1000 }};
    const temporizador = document.getElementById('temporizador');
    const mensaje = document.getElementById('mensaje-tiempo');

    function actualizarTemporizador() {
        const diferencia = Math.max(0, Math.floor((fechaFin - Date.now()) / 1000));

        const minutos = Math.floor(diferencia / 60);
        const segundos = diferencia % 60;

        temporizador.textContent =
            String(minutos).padStart(2, '0') + ':' +
            String(segundos).padStart(2, '0');

        if (diferencia <= 0) {
            temporizador.textContent = '00:00';
            mensaje.textContent = 'El tiempo de autorización ha terminado.';

            document.querySelectorAll('#formulario-testimonio form, #formulario-fotografia form')
                .forEach(formulario => {
                    formulario.querySelectorAll('input, textarea, button')
                        .forEach(elemento => elemento.disabled = true);
                });
        }
    }

    actualizarTemporizador();
    setInterval(actualizarTemporizador, 1000);
</script>
@endif

</body>
</html>
