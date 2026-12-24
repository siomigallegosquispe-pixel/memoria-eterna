<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Autorizaciones | Memoria Eterna</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f2eb;
            color: #393b32;
        }

        header {
            background: #626d53;
            color: white;
            padding: 22px 6%;
        }

        header h1 {
            margin: 0 0 6px;
            font-family: Georgia, serif;
            font-size: 27px;
        }

        header p { margin: 0; color: #e8e8df; }

        main {
            max-width: 1150px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        a, button { cursor: pointer; }

        .back {
            color: #626d53;
            text-decoration: none;
            font-weight: bold;
        }

        .panel {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 3px 15px #0000000b;
        }

        h2 {
            margin-top: 0;
            font-family: Georgia, serif;
            color: #626d53;
        }

        .description {
            color: #777;
            line-height: 1.6;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            padding: 14px 12px;
            border-bottom: 1px solid #eeeae1;
            text-align: left;
            font-size: 14px;
        }

        th {
            color: #626d53;
            background: #f8f6f1;
        }

        .btn {
            border: 0;
            border-radius: 6px;
            padding: 10px 14px;
            font-weight: bold;
            font-size: 13px;
        }

        .authorize {
            background: #626d53;
            color: white;
        }

        .revoke {
            background: #f4e5df;
            color: #9b493b;
        }

        .success {
            background: #e5efdf;
            color: #42623b;
            padding: 14px;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        .status {
            display: inline-block;
            padding: 6px 9px;
            border-radius: 20px;
            font-size: 12px;
            background: #eee;
        }

        .active { background: #e5efdf; color: #42623b; }
        .expired { background: #f2eee5; color: #786b4d; }
        .revoked { background: #f4e5df; color: #9b493b; }

        .empty {
            text-align: center;
            color: #888;
            padding: 25px;
        }

        .table-wrap { overflow-x: auto; }

        @media(max-width: 650px) {
            header { padding: 20px; }
            main { margin-top: 20px; padding: 0 12px; }
            .panel { padding: 16px; }
            th, td { white-space: nowrap; }
        }
    </style>
</head>

<body>

<header>
    <h1>Memoria Eterna</h1>
    <p>Administración de autorizaciones familiares</p>
</header>

<main>

    <div class="topbar">
        <div>
            <h2>Autorizaciones de publicación</h2>
            <p class="description">
                Desde aquí puedes conceder a los familiares un periodo de
                30 minutos para compartir recuerdos y testimonios.
            </p>
        </div>

        <a class="back" href="{{ url('/admin/dashboard') }}">
            Volver al panel
        </a>
    </div>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <section class="panel">
        <h2>Familiares registrados</h2>

        <p class="description">
            Selecciona al familiar y concede el permiso de publicación.
            Una nueva autorización reemplazará cualquier autorización anterior
            que todavía esté vigente.
        </p>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Familiar</th>
                        <th>Correo electrónico</th>
                        <th>Persona vinculada</th>
                        <th>Acción</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($familiares as $familiar)
                        <tr>
                            <td>{{ $familiar->name }}</td>
                            <td>{{ $familiar->email }}</td>
                            <td>
                                {{ $familiar->fallecido?->nombres ?? 'Sin vincular' }}
                                {{ $familiar->fallecido?->apellidos ?? '' }}
                            </td>
                            <td>
                                <form
                                    action="{{ route('admin.autorizaciones.autorizar', $familiar) }}"
                                    method="POST"
                                    onsubmit="return confirm('¿Conceder 30 minutos de publicación a este familiar?')"
                                >
                                    @csrf
                                    <button class="btn authorize" type="submit">
                                        Autorizar 30 minutos
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty">
                                No hay familiares activos registrados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="panel">
        <h2>Historial de autorizaciones</h2>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Familiar</th>
                        <th>Autorizado por</th>
                        <th>Inicio</th>
                        <th>Finalización</th>
                        <th>Estado</th>
                        <th>Acción</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($autorizaciones as $autorizacion)
                        @php
                            $estaRevocada = $autorizacion->revocada_en !== null;
                            $estaVigente = !$estaRevocada
                                && $autorizacion->fecha_inicio->lte(now())
                                && $autorizacion->fecha_fin->gt(now());
                        @endphp

                        <tr>
                            <td>
                                {{ $autorizacion->familiar?->name ?? 'Familiar eliminado' }}
                            </td>

                            <td>
                                {{ $autorizacion->administrador?->name ?? 'Administrador' }}
                            </td>

                            <td>
                                {{ $autorizacion->fecha_inicio->format('d/m/Y H:i') }}
                            </td>

                            <td>
                                {{ $autorizacion->fecha_fin->format('d/m/Y H:i') }}
                            </td>

                            <td>
                                @if($estaRevocada)
                                    <span class="status revoked">Revocada</span>
                                @elseif($estaVigente)
                                    <span class="status active">Vigente</span>
                                @else
                                    <span class="status expired">Finalizada</span>
                                @endif
                            </td>

                            <td>
                                @if($estaVigente)
                                    <form
                                        action="{{ route('admin.autorizaciones.revocar', $autorizacion) }}"
                                        method="POST"
                                        onsubmit="return confirm('¿Revocar esta autorización?')"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <button class="btn revoke" type="submit">
                                            Revocar
                                        </button>
                                    </form>
                                @else
                                    —
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty">
                                Todavía no existen autorizaciones registradas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top:20px;">
            {{ $autorizaciones->links() }}
        </div>
    </section>

</main>

</body>
</html>
