@extends('layouts.admin')

@section('content')

<div style="max-width:1200px; margin:auto;">

    <div style="margin-bottom:28px;">
        <h1 style="font-family:'Playfair Display',serif; font-size:30px; color:#393832; margin:0;">
            Recuerdos fotográficos
        </h1>
        <p style="color:#777; margin-top:8px;">
            Administra y revisa las fotografías compartidas en los memoriales.
        </p>
    </div>

    @if(session('success'))
        <div style="background:#edf5ed; color:#456344; padding:14px 18px; border-radius:10px; margin-bottom:20px;">
            {{ session('success') }}
        </div>
    @endif

    <div style="background:white; padding:22px; border-radius:14px; margin-bottom:22px; box-shadow:0 3px 15px rgba(0,0,0,.04);">

        <form method="GET" action="{{ route('admin.recuerdos.index') }}"
              style="display:flex; gap:12px; flex-wrap:wrap;">

            <input
                type="text"
                name="buscar"
                value="{{ request('buscar') }}"
                placeholder="Buscar por persona fallecida..."
                style="flex:1; min-width:220px; padding:12px; border:1px solid #ddd; border-radius:8px;"
            >

            <select name="estado"
                    style="padding:12px; border:1px solid #ddd; border-radius:8px;">
                <option value="">Todos los estados</option>
                <option value="pendiente" @selected(request('estado') === 'pendiente')>Pendientes</option>
                <option value="aprobado" @selected(request('estado') === 'aprobado')>Aprobados</option>
                <option value="rechazado" @selected(request('estado') === 'rechazado')>Rechazados</option>
            </select>

            <button type="submit"
                    style="background:#78816A; color:white; border:0; padding:12px 22px; border-radius:8px; cursor:pointer;">
                Buscar
            </button>

            <a href="{{ route('admin.recuerdos.index') }}"
               style="padding:12px 18px; color:#626B55; text-decoration:none;">
                Limpiar
            </a>
        </form>
    </div>

    <div style="background:white; border-radius:14px; padding:22px; box-shadow:0 3px 15px rgba(0,0,0,.04);">

        @forelse($recuerdos as $recuerdo)

            <div style="display:flex; gap:22px; padding:20px 0; border-bottom:1px solid #eee; flex-wrap:wrap;">

                <div style="width:150px; height:150px; background:#F8F6F1; border-radius:12px; overflow:hidden;">
                    <img
                        src="{{ asset('storage/'.$recuerdo->fotografia) }}"
                        alt="Fotografía del recuerdo"
                        style="width:100%; height:100%; object-fit:cover;"
                    >
                </div>

                <div style="flex:1; min-width:230px;">

                    <h3 style="color:#393832; margin:0 0 8px;">
                        {{ $recuerdo->fallecido->nombres ?? '' }}
                        {{ $recuerdo->fallecido->apellidos ?? '' }}
                    </h3>

                    <p style="color:#777; margin:5px 0;">
                        Publicado por:
                        {{ $recuerdo->familiar->name ?? 'Administrador o registro interno' }}
                    </p>

                    <p style="color:#777; margin:5px 0;">
                        Fecha: {{ $recuerdo->created_at->format('d/m/Y H:i') }}
                    </p>

                    @if($recuerdo->descripcion)
                        <p style="color:#555; margin-top:12px;">
                            {{ $recuerdo->descripcion }}
                        </p>
                    @endif

                    <div style="margin-top:12px;">
                        @if($recuerdo->estado === 'pendiente')
                            <span style="background:#fff3d9; color:#9a722d; padding:6px 12px; border-radius:20px; font-size:12px;">
                                Pendiente
                            </span>
                        @elseif($recuerdo->estado === 'aprobado')
                            <span style="background:#eaf3e9; color:#52734e; padding:6px 12px; border-radius:20px; font-size:12px;">
                                Aprobado
                            </span>
                        @else
                            <span style="background:#f9e9e7; color:#a34f46; padding:6px 12px; border-radius:20px; font-size:12px;">
                                Rechazado
                            </span>
                        @endif
                    </div>

                    <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:18px;">

                        @if($recuerdo->estado !== 'aprobado')
                            <form method="POST" action="{{ route('admin.recuerdos.aprobar', $recuerdo) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                        style="background:#78816A; color:white; border:0; padding:9px 15px; border-radius:7px; cursor:pointer;">
                                    Aprobar
                                </button>
                            </form>
                        @endif

                        @if($recuerdo->estado !== 'rechazado')
                            <form method="POST" action="{{ route('admin.recuerdos.rechazar', $recuerdo) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                        style="background:#eee8df; color:#625b50; border:0; padding:9px 15px; border-radius:7px; cursor:pointer;">
                                    Rechazar
                                </button>
                            </form>
                        @endif

                        <form method="POST"
                              action="{{ route('admin.recuerdos.destroy', $recuerdo) }}"
                              onsubmit="return confirm('¿Estás seguro de eliminar este recuerdo?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    style="background:#f8e9e7; color:#a34f46; border:0; padding:9px 15px; border-radius:7px; cursor:pointer;">
                                Eliminar
                            </button>
                        </form>

                    </div>
                </div>
            </div>

        @empty

            <div style="text-align:center; padding:55px 20px;">
                <h3 style="color:#626B55; font-family:'Playfair Display',serif;">
                    Aún no hay recuerdos registrados
                </h3>
                <p style="color:#888;">
                    Las fotografías compartidas aparecerán aquí para su revisión.
                </p>
            </div>

        @endforelse

        <div style="margin-top:22px;">
            {{ $recuerdos->links() }}
        </div>

    </div>

</div>

@endsection
