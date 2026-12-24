@extends('layouts.admin')

@section('title', 'Personas fallecidas')
@section('page-title', 'Registro de fallecidos')

@section('content')

<div class="page-heading">
    <div>
        <h3>Personas fallecidas</h3>
        <p>Consulta y administra los registros de las personas del cementerio.</p>
    </div>

    <a href="{{ route('admin.fallecidos.create') }}" class="btn">
        + Registrar fallecido
    </a>
</div>

<div class="panel">

    <form action="{{ route('admin.fallecidos.index') }}" method="GET"
          style="display:flex; gap:10px; margin-bottom:22px; flex-wrap:wrap;">

        <input
            type="text"
            name="buscar"
            value="{{ request('buscar') }}"
            placeholder="Buscar por nombres, apellidos o número de nicho..."
            style="flex:1; min-width:220px; padding:12px; border:1px solid #EAE2D6; border-radius:7px; font-family:inherit; font-size:12px;"
        >

        <button type="submit" class="btn">Buscar</button>

        @if(request('buscar'))
            <a href="{{ route('admin.fallecidos.index') }}" class="btn btn-secondary">
                Limpiar
            </a>
        @endif
    </form>

    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px; gap:10px; flex-wrap:wrap;">
        <strong style="font-size:13px;">Listado de registros</strong>
        <span style="font-size:11px; color:#89877E;">
            {{ $fallecidos->total() }} registros encontrados
        </span>
    </div>

    <div style="overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse; min-width:750px; font-size:12px;">

            <thead>
                <tr style="background:#F8F6F1; text-align:left;">
                    <th style="padding:14px;">Fotografía</th>
                    <th style="padding:14px;">Nombres y apellidos</th>
                    <th style="padding:14px;">Fecha de fallecimiento</th>
                    <th style="padding:14px;">Ubicación</th>
                    <th style="padding:14px;">Estado</th>
                    <th style="padding:14px;">Acciones</th>
                </tr>
            </thead>

            <tbody>

                @forelse($fallecidos as $fallecido)

                    <tr style="border-bottom:1px solid #EEE9DF;">

                        <td style="padding:12px 14px;">
                            @if($fallecido->fotografia)
                                <img
                                    src="{{ asset('storage/' . $fallecido->fotografia) }}"
                                    alt="Fotografía de {{ $fallecido->nombres }}"
                                    style="width:48px; height:48px; object-fit:cover; border-radius:8px;"
                                >
                            @else
                                <div style="width:48px; height:48px; background:#F0EFE8; border-radius:8px; display:grid; place-items:center; color:#78816A; font-size:20px;">
                                    ♧
                                </div>
                            @endif
                        </td>

                        <td style="padding:12px 14px;">
                            <strong>
                                {{ $fallecido->nombres }} {{ $fallecido->apellidos }}
                            </strong>
                        </td>

                        <td style="padding:12px 14px;">
                            {{ $fallecido->fecha_fallecimiento->format('d/m/Y') }}
                        </td>

                        <td style="padding:12px 14px;">
                            {{ $fallecido->sector ?? 'Sin sector' }}
                            @if($fallecido->numero_nicho)
                                · Nicho {{ $fallecido->numero_nicho }}
                            @endif
                        </td>

                        <td style="padding:12px 14px;">
                            @if($fallecido->is_active)
                                <span style="background:#EDF3E9; color:#4D6844; padding:5px 9px; border-radius:20px;">
                                    Activo
                                </span>
                            @else
                                <span style="background:#F2EEE8; color:#77756D; padding:5px 9px; border-radius:20px;">
                                    Inactivo
                                </span>
                            @endif
                        </td>

                        <td style="padding:12px 14px;">
                            <div style="display:flex; gap:10px; align-items:center;">
                                <a href="{{ route('admin.fallecidos.show', $fallecido) }}"
                                   style="color:#78816A; text-decoration:none;">
                                    Ver
                                </a>

                                <a href="{{ route('admin.fallecidos.edit', $fallecido) }}"
                                   style="color:#9A805A; text-decoration:none;">
                                    Editar
                                </a>

                                @if($fallecido->is_active)
                                    <form action="{{ route('admin.fallecidos.destroy', $fallecido) }}"
                                          method="POST"
                                          onsubmit="return confirm('¿Deseas desactivar este registro?');">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                style="border:none; background:none; color:#A45D50; cursor:pointer; font-family:inherit; font-size:12px;">
                                            Desactivar
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="6" style="padding:35px; text-align:center; color:#89877E;">
                            <strong>No hay personas registradas todavía.</strong>
                            <p style="margin-top:8px;">
                                Cuando registres a la primera persona, aparecerá aquí.
                            </p>
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>
    </div>

    <div style="margin-top:20px;">
        {{ $fallecidos->links() }}
    </div>

</div>

@endsection
