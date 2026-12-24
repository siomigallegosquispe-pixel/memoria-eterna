@extends('layouts.admin')

@section('content')

<div style="max-width:1200px; margin:auto;">

    <div style="margin-bottom:28px;">
        <h1 style="font-family:'Playfair Display',serif; font-size:30px; color:#393832; margin:0;">
            Testimonios y palabras de recuerdo
        </h1>
        <p style="color:#777; margin-top:8px;">
            Revisa y administra los mensajes compartidos en los memoriales.
        </p>
    </div>

    @if(session('success'))
        <div style="background:#edf5ed; color:#456344; padding:14px 18px; border-radius:10px; margin-bottom:20px;">
            {{ session('success') }}
        </div>
    @endif

    <div style="background:white; padding:22px; border-radius:14px; margin-bottom:22px; box-shadow:0 3px 15px rgba(0,0,0,.04);">

        <form method="GET" action="{{ route('admin.testimonios.index') }}"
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

            <a href="{{ route('admin.testimonios.index') }}"
               style="padding:12px 18px; color:#626B55; text-decoration:none;">
                Limpiar
            </a>
        </form>
    </div>

    <div style="background:white; border-radius:14px; padding:22px; box-shadow:0 3px 15px rgba(0,0,0,.04);">

        @forelse($testimonios as $testimonio)

            <div style="padding:24px 0; border-bottom:1px solid #eee;">

                <div style="display:flex; justify-content:space-between; gap:15px; flex-wrap:wrap;">

                    <div>
                        <h3 style="color:#393832; margin:0 0 8px;">
                            {{ $testimonio->fallecido->nombres ?? '' }}
                            {{ $testimonio->fallecido->apellidos ?? '' }}
                        </h3>

                        <p style="color:#777; margin:5px 0;">
                            Escrito por:
                            {{ $testimonio->familiar->name ?? 'Administrador o registro interno' }}
                        </p>

                        <p style="color:#777; margin:5px 0;">
                            Fecha: {{ $testimonio->created_at->format('d/m/Y H:i') }}
                        </p>
                    </div>

                    <div>
                        @if($testimonio->estado === 'pendiente')
                            <span style="background:#fff3d9; color:#9a722d; padding:7px 13px; border-radius:20px; font-size:12px;">
                                Pendiente
                            </span>
                        @elseif($testimonio->estado === 'aprobado')
                            <span style="background:#eaf3e9; color:#52734e; padding:7px 13px; border-radius:20px; font-size:12px;">
                                Aprobado
                            </span>
                        @else
                            <span style="background:#f9e9e7; color:#a34f46; padding:7px 13px; border-radius:20px; font-size:12px;">
                                Rechazado
                            </span>
                        @endif
                    </div>

                </div>

                <div style="background:#F8F6F1; padding:20px; border-radius:12px; margin-top:18px; color:#514e46; line-height:1.8;">
                    {{ $testimonio->contenido }}
                </div>

                <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:18px;">

                    @if($testimonio->estado !== 'aprobado')
                        <form method="POST" action="{{ route('admin.testimonios.aprobar', $testimonio) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                    style="background:#78816A; color:white; border:0; padding:9px 15px; border-radius:7px; cursor:pointer;">
                                Aprobar
                            </button>
                        </form>
                    @endif

                    @if($testimonio->estado !== 'rechazado')
                        <form method="POST" action="{{ route('admin.testimonios.rechazar', $testimonio) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                    style="background:#eee8df; color:#625b50; border:0; padding:9px 15px; border-radius:7px; cursor:pointer;">
                                Rechazar
                            </button>
                        </form>
                    @endif

                    <form method="POST"
                          action="{{ route('admin.testimonios.destroy', $testimonio) }}"
                          onsubmit="return confirm('¿Estás seguro de eliminar este testimonio?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                style="background:#f8e9e7; color:#a34f46; border:0; padding:9px 15px; border-radius:7px; cursor:pointer;">
                            Eliminar
                        </button>
                    </form>

                </div>

            </div>

        @empty

            <div style="text-align:center; padding:55px 20px;">
                <h3 style="color:#626B55; font-family:'Playfair Display',serif;">
                    Aún no hay testimonios registrados
                </h3>
                <p style="color:#888;">
                    Los mensajes compartidos por los familiares aparecerán aquí para su revisión.
                </p>
            </div>

        @endforelse

        <div style="margin-top:22px;">
            {{ $testimonios->links() }}
        </div>

    </div>

</div>

@endsection
