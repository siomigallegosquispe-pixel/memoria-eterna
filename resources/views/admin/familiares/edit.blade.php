@extends('layouts.admin')

@section('title', 'Editar familiar')

@section('content')

<div class="page-header">
    <div>
        <h1>Editar información del familiar</h1>
        <p>Actualiza los datos de acceso y la vinculación familiar.</p>
    </div>

    <a href="{{ route('admin.familiares.index') }}" class="btn btn-light">
        Volver al listado
    </a>
</div>

<div class="form-card">

    @if($errors->any())
        <div class="alert alert-error">
            <strong>Revisa los siguientes datos:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        action="{{ route('admin.familiares.update', $familiar) }}"
        method="POST"
    >
        @csrf
        @method('PUT')

        <div class="form-section">
            <h2>Datos personales y de acceso</h2>

            <div class="form-group">
                <label for="name">Nombre completo</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $familiar->name) }}"
                    required
                >
            </div>

            <div class="form-group">
                <label for="email">Correo electrónico</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email', $familiar->email) }}"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Nueva contraseña</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Dejar vacío si no deseas cambiarla"
                >
                <small>Si deseas cambiarla, debe tener al menos 8 caracteres.</small>
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirmar nueva contraseña</label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Repite la nueva contraseña"
                >
            </div>
        </div>

        <div class="form-section">
            <h2>Vinculación con el memorial</h2>

            <div class="form-group">
                <label for="fallecido_id">Persona fallecida</label>

                <select id="fallecido_id" name="fallecido_id">
                    <option value="">Sin vinculación</option>

                    @foreach($fallecidos as $fallecido)
                        <option
                            value="{{ $fallecido->id }}"
                            {{ (string) old('fallecido_id', $familiar->fallecido_id) === (string) $fallecido->id ? 'selected' : '' }}
                        >
                            {{ $fallecido->nombres }} {{ $fallecido->apellidos }}
                        </option>
                    @endforeach
                </select>

                <small>
                    Puedes vincular esta cuenta con una persona fallecida registrada.
                </small>
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('admin.familiares.index') }}" class="btn btn-light">
                Cancelar
            </a>

            <button type="submit" class="btn btn-primary">
                Guardar cambios
            </button>
        </div>

    </form>

</div>

<style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
    }

    .page-header h1 {
        font-family: 'Playfair Display', serif;
        font-size: 27px;
        font-weight: 500;
        color: #393832;
    }

    .page-header p {
        color: #89877E;
        font-size: 12px;
        margin-top: 7px;
    }

    .form-card {
        background: white;
        border: 1px solid #EEE9DF;
        border-radius: 11px;
        padding: 28px;
        max-width: 850px;
    }

    .form-section {
        padding-bottom: 25px;
        margin-bottom: 25px;
        border-bottom: 1px solid #EEE9DF;
    }

    .form-section h2 {
        font-size: 14px;
        color: #626B55;
        margin-bottom: 20px;
    }

    .form-group {
        margin-bottom: 19px;
    }

    .form-group label {
        display: block;
        color: #55534C;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .form-group input,
    .form-group select {
        width: 100%;
        padding: 12px 13px;
        border: 1px solid #EAE2D6;
        border-radius: 7px;
        font-family: inherit;
        font-size: 12px;
        color: #393832;
        background: white;
        outline: none;
    }

    .form-group input:focus,
    .form-group select:focus {
        border-color: #78816A;
    }

    .form-group small {
        display: block;
        color: #89877E;
        font-size: 10px;
        margin-top: 7px;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }

    .btn {
        display: inline-block;
        padding: 11px 17px;
        border-radius: 7px;
        text-decoration: none;
        border: none;
        font-family: inherit;
        font-size: 12px;
        cursor: pointer;
    }

    .btn-primary {
        background: #78816A;
        color: white;
    }

    .btn-primary:hover {
        background: #626B55;
    }

    .btn-light {
        background: #EAE2D6;
        color: #393832;
    }

    .alert {
        padding: 15px;
        border-radius: 7px;
        margin-bottom: 20px;
        font-size: 12px;
    }

    .alert-error {
        background: #F5E9E5;
        color: #956454;
    }

    .alert ul {
        margin: 8px 0 0 18px;
    }

    @media(max-width: 650px) {
        .page-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .form-card {
            padding: 18px;
        }

        .form-actions {
            flex-direction: column;
        }

        .form-actions .btn {
            text-align: center;
        }
    }
</style>

@endsection