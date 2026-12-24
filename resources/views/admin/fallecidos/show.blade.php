@extends('layouts.admin')

@section('content')

<style>
    .detail-container {
        max-width: 1050px;
        margin: auto;
    }

    .detail-header {
        margin-bottom: 25px;
    }

    .detail-header h1 {
        font-family: 'Playfair Display', serif;
        color: #393832;
        font-size: 29px;
        margin: 0 0 7px;
    }

    .detail-header p {
        color: #77766d;
        font-size: 14px;
        margin: 0;
    }

    .detail-card {
        background: #fff;
        border: 1px solid #e9e5dc;
        border-radius: 15px;
        padding: 30px;
        box-shadow: 0 5px 20px rgba(57,56,50,.04);
    }

    .person-header {
        display: flex;
        align-items: center;
        gap: 25px;
        padding-bottom: 28px;
        border-bottom: 1px solid #eeeae2;
        margin-bottom: 25px;
    }

    .person-photo, .photo-placeholder {
        width: 145px;
        height: 145px;
        border-radius: 12px;
        object-fit: cover;
        background: #eeeae2;
    }

    .photo-placeholder {
        display: flex;
        align-items: center;
        justify-content: center;
        color: #78816a;
        font-size: 13px;
    }

    .person-name {
        font-family: 'Playfair Display', serif;
        font-size: 27px;
        color: #393832;
        margin: 0 0 10px;
    }

    .person-dates {
        color: #77766d;
        font-size: 14px;
    }

    .section-title {
        font-size: 16px;
        color: #626b55;
        padding-bottom: 12px;
        border-bottom: 1px solid #eeeae2;
        margin: 25px 0 18px;
    }

    .data-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }

    .data-item label {
        display: block;
        font-size: 12px;
        color: #88877f;
        margin-bottom: 6px;
    }

    .data-item p {
        color: #393832;
        font-size: 14px;
        margin: 0;
        font-weight: 500;
    }

    .biography {
        color: #49483f;
        line-height: 1.8;
        font-size: 14px;
        white-space: pre-line;
    }

    .status {
        display: inline-block;
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .active {
        background: #e8eee3;
        color: #526447;
    }

    .inactive {
        background: #f4e8e4;
        color: #945b4d;
    }

    .qr-section {
        background: #faf9f6;
        border: 1px solid #e9e5dc;
        border-radius: 14px;
        padding: 25px;
        text-align: center;
        margin-top: 25px;
    }

    .qr-section h3 {
        color: #393832;
        font-family: 'Playfair Display', serif;
        margin: 0 0 10px;
        font-size: 21px;
    }

    .qr-section p {
        color: #77766d;
        font-size: 13px;
        line-height: 1.7;
    }

    .qr-code {
        display: block;
        width: 230px;
        height: 230px;
        margin: 20px auto;
        padding: 12px;
        background: white;
        border: 1px solid #e9e5dc;
        border-radius: 10px;
    }

    .qr-code img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    .qr-buttons {
        display: flex;
        justify-content: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-top: 18px;
    }

    .actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid #eeeae2;
        flex-wrap: wrap;
    }

    .btn {
        display: inline-block;
        text-decoration: none;
        border: none;
        border-radius: 8px;
        padding: 12px 19px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
    }

    .btn-back {
        background: #eeeae2;
        color: #49483f;
    }

    .btn-edit {
        background: #78816a;
        color: white;
    }

    .btn-qr {
        background: #78816a;
        color: white;
    }

    .btn-memorial {
        background: #e9e5dc;
        color: #49483f;
    }

    @media(max-width: 650px) {
        .person-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .data-grid {
            grid-template-columns: 1fr;
        }

        .detail-card {
            padding: 20px;
        }
    }
</style>

<div class="detail-container">

    <div class="detail-header">
        <h1>Ficha del registro</h1>
        <p>Información personal y ubicación en el cementerio.</p>
    </div>

    <div class="detail-card">

        <div class="person-header">

            @if($fallecido->fotografia)
                <img
                    src="{{ asset('storage/' . $fallecido->fotografia) }}"
                    alt="Fotografía de {{ $fallecido->nombres }}"
                    class="person-photo">
            @else
                <div class="photo-placeholder">
                    Sin fotografía
                </div>
            @endif

            <div>
                <h2 class="person-name">
                    {{ $fallecido->nombres }} {{ $fallecido->apellidos }}
                </h2>

                <p class="person-dates">
                    Fallecimiento:
                    {{ $fallecido->fecha_fallecimiento->format('d/m/Y') }}
                </p>

                <p>
                    @if($fallecido->is_active)
                        <span class="status active">Registro activo</span>
                    @else
                        <span class="status inactive">Registro inactivo</span>
                    @endif
                </p>
            </div>

        </div>

        <h3 class="section-title">Información personal</h3>

        <div class="data-grid">

            <div class="data-item">
                <label>Nombres</label>
                <p>{{ $fallecido->nombres }}</p>
            </div>

            <div class="data-item">
                <label>Apellidos</label>
                <p>{{ $fallecido->apellidos }}</p>
            </div>

            <div class="data-item">
                <label>Fecha de nacimiento</label>
                <p>
                    {{ $fallecido->fecha_nacimiento
                        ? $fallecido->fecha_nacimiento->format('d/m/Y')
                        : 'No registrada' }}
                </p>
            </div>

            <div class="data-item">
                <label>Fecha de fallecimiento</label>
                <p>{{ $fallecido->fecha_fallecimiento->format('d/m/Y') }}</p>
            </div>

        </div>

        <h3 class="section-title">Biografía o semblanza</h3>

        <div class="biography">
            {{ $fallecido->biografia ?: 'Todavía no se ha registrado una biografía.' }}
        </div>

        <h3 class="section-title">Ubicación en el cementerio</h3>

        <div class="data-grid">

            <div class="data-item">
                <label>Sección</label>
                <p>{{ $fallecido->seccion ?: 'No registrada' }}</p>
            </div>

            <div class="data-item">
                <label>Sector</label>
                <p>{{ $fallecido->sector ?: 'No registrado' }}</p>
            </div>

            <div class="data-item">
                <label>Pabellón</label>
                <p>{{ $fallecido->pabellon ?: 'No registrado' }}</p>
            </div>

            <div class="data-item">
                <label>Fila</label>
                <p>{{ $fallecido->fila ?: 'No registrada' }}</p>
            </div>

            <div class="data-item">
                <label>Número de nicho</label>
                <p>{{ $fallecido->numero_nicho ?: 'No registrado' }}</p>
            </div>

        </div>

        <h3 class="section-title">Información del registro</h3>

        <div class="data-grid">

            <div class="data-item">
                <label>Registrado por</label>
                <p>{{ $fallecido->administrador?->name ?? 'No disponible' }}</p>
            </div>

            <div class="data-item">
                <label>Fecha de creación</label>
                <p>{{ $fallecido->created_at->format('d/m/Y H:i') }}</p>
            </div>

        </div>

        <!-- Código QR del memorial -->
        <div class="qr-section">

            <h3>Código QR del memorial</h3>

            <p>
                Este código permite ingresar directamente al memorial digital
                de {{ $fallecido->nombres }} {{ $fallecido->apellidos }}.
            </p>

            <div class="qr-code">
                <img
                    src="{{ route('admin.fallecidos.codigo-qr.mostrar', $fallecido) }}"
                    alt="Código QR del memorial">
            </div>

            <p>
                Código permanente:
                <strong>{{ $fallecido->codigo_memorial }}</strong>
            </p>

            <div class="qr-buttons">

                <a
                    href="{{ route('admin.fallecidos.codigo-qr', $fallecido) }}"
                    class="btn btn-qr">
                    Descargar código QR
                </a>

                <a
                    href="{{ route('memorial.mostrar', ['codigo' => $fallecido->codigo_memorial]) }}"
                    target="_blank"
                    class="btn btn-memorial">
                    Abrir memorial digital
                </a>

            </div>

        </div>

        <div class="actions">

            <a href="{{ route('admin.fallecidos.index') }}"
               class="btn btn-back">
                Volver al listado
            </a>

            <a href="{{ route('admin.fallecidos.edit', $fallecido) }}"
               class="btn btn-edit">
                Editar información
            </a>

        </div>

    </div>

</div>

@endsection
