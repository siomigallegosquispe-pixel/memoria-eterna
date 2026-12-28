<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solicitudes | Memoria Eterna</title>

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

        header p {
            margin: 0;
            color: #e8e8df;
        }

        main {
            max-width: 1200px;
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

        h2 {
            margin-top: 0;
            font-family: Georgia, serif;
            color: #626d53;
        }

        .description {
            color: #777;
            line-height: 1.6;
        }

        .back {
            color: #626d53;
            text-decoration: none;
            font-weight: bold;
        }

        .panel {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 15px #0000000b;
        }

        .table-wrap {
            overflow-x: auto;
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

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
        }

        .pending {
            background: #f5edda;
            color: #80652b;
        }

        .approved {
            background: #e5efdf;
            color: #42623b;
        }

        .rejected {
            background: #f4e5df;
            color: #9b493b;
        }

        .btn {
            border: 0;
            border-radius: 6px;
            padding: 9px 12px;
            font-weight: bold;
            font-size: 12px;
            cursor: pointer;
        }

        .approve {
            background: #626d53;
            color: white;
        }

        .reject {
            background: #f4e5df;
            color: #9b493b;
        }

        .success, .error {
            padding: 14px;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        .success {
            background: #e5efdf;
            color: #42623b;
        }

        .error {
            background: #f4e5df;
            color: #9b493b;
        }

        .empty {
            text-align: center;
            color: #888;
            padding: 30px;
        }

        .actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .pagination {
            margin-top: 20px;
        }

        @media(max-width: 650px) {
            header { padding: 20px; }
            main { margin-top: 20px; padding: 0 12px; }
            .panel { padding: 15px; }
            th, td { white-space: nowrap; }
        }
    </style>
</head>

<body>

<header>
    <h1>Memoria Eterna</h1>
    <p>Administración de solicitudes familiares</p>
</header>

<main>

    <div class="topbar">
        <div>
            <h2>Solicitudes de publicación</h2>
            <p class="description">
                Revisa las solicitudes de los familiares antes de conceder
                el permiso de publicación de 30 minutos.
            </p>
        </div>

        <a class="back" href="{{ route('admin.dashboard') }}">
            Volver al panel
        </a>
    </div>

    {{-- Mensaje de operación exitosa --}}
    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Mensaje de error --}}
    @if(session('error'))
        <div class="error">
            {{ session('error') }}
        </div>
    @endif

    <section class="panel">

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Familiar</th>
                        <th>Correo electrónico</th>
                        <th>Persona del memorial</th>
                        <th>Fecha de solicitud</th>
                        <th>Estado</th>
                        <th>Revisado por</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($solicitudes as $solicitud)
                        <tr>
                            <td>
                                {{ $solicitud->familiar?->name ?? 'Familiar eliminado' }}
                            </td>

                            <td>
                                {{ $solicitud->familiar?->email ?? 'No disponible' }}
                            </td>

                            <td>
                                {{ $solicitud->fallecido?->nombres ?? '' }}
                                {{ $solicitud->fallecido?->apellidos ?? '' }}
                            </td>

                            <td>
                                {{ $solicitud->created_at?->format('d/m/Y H:i') }}
                            </td>

                            <td>
                                @if($solicitud->estado === 'pendiente')
                                    <span class="status pending">Pendiente</span>
                                @elseif($solicitud->estado === 'aprobada')
                                    <span class="status approved">Aprobada</span>
                                @elseif($solicitud->estado === 'rechazada')
                                    <span class="status rejected">Rechazada</span>
                                @endif
                            </td>

                            <td>
                                {{ $solicitud->revisor?->name ?? '—' }}
                            </td>

                            <td>
                                @if($solicitud->estado === 'pendiente')
                                    <div class="actions">

                                        <form
                                            action="{{ route('admin.solicitudes.aprobar', $solicitud) }}"
                                            method="POST"
                                            onsubmit="return confirm('¿Aprobar esta solicitud y conceder 30 minutos de publicación?')"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            <button class="btn approve" type="submit">
                                                Aprobar
                                            </button>
                                        </form>

                                        <form
                                            action="{{ route('admin.solicitudes.rechazar', $solicitud) }}"
                                            method="POST"
                                            onsubmit="return confirm('¿Rechazar esta solicitud?')"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            <button class="btn reject" type="submit">
                                                Rechazar
                                            </button>
                                        </form>

                                    </div>
                                @else
                                    —
                                @endif
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="empty">
                                Todavía no hay solicitudes registradas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $solicitudes->links() }}
        </div>

    </section>

</main>

</body>
</html>
