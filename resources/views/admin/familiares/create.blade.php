@extends('layouts.admin')

@section('title', 'Registrar familiar')

@section('content')

<div class="page-header">
    <div>
        <h1>Registrar familiar</h1>
        <p>Crea una cuenta de acceso para un familiar del cementerio.</p>
    </div>

    <a href="{{ route('admin.familiares.index') }}" class="btn btn-light">
        Volver al listado
    </a>
</div>

<div class="form-card">

    <div class="form-heading">
        <h2>Información de la cuenta</h2>
        <p>Completa los datos para crear el acceso familiar.</p>
    </div>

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

    <form action="{{ route('admin.familiares.store') }}" method="POST">
        @csrf

        <div class="form-section">
            <h3>Datos personales y de acceso</h3>

            <div class="form-group">
                <label for="name">Nombre completo del familiar *</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Ejemplo: María Quispe Mamani"
                    maxlength="255"
                    required
                >
                @error('name')
                    <small class="field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Correo electrónico *</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Ejemplo: familiar@correo.com"
                    maxlength="255"
                    required
                >
                @error('email')
                    <small class="field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-row">

                <div class="form-group">
                    <label for="password">Contraseña *</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Mínimo 8 caracteres"
                        minlength="8"
                        required
                        autocomplete="new-password"
                    >
                    @error('password')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Confirmar contraseña *</label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Repite la contraseña"
                        minlength="8"
                        required
                        autocomplete="new-password"
                    >
                </div>

            </div>
        </div>

        <div class="form-section">
            <h3>Vinculación con el memorial</h3>

            <div class="form-group">
                <label for="fallecido_id">Persona fallecida</label>

                <select id="fallecido_id" name="fallecido_id">
                    <option value="">Seleccionar posteriormente</option>

                    @foreach($fallecidos as $fallecido)
                        <option
                            value="{{ $fallecido->id }}"
                            {{ old('fallecido_id') == $fallecido->id ? 'selected' : '' }}
                        >
                            {{ $fallecido->nombres }} {{ $fallecido->apellidos }}
                        </option>
                    @endforeach
                </select>

                <small class="help-text">
                    Puedes vincular esta cuenta con una persona fallecida.
                    Si todavía no corresponde, podrás hacerlo posteriormente.
                </small>

                @error('fallecido_id')
                    <small class="field-error">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <div class="information-notice">
            <strong>Importante</strong>
            <p>
                Esta cuenta será creada por la administración del cementerio.
                El familiar utilizará el correo y la contraseña asignados
                para ingresar a su espacio correspondiente.
            </p>
        </div>

        <div class="form-actions">
            <a href="{{ route('admin.familiares.index') }}" class="btn btn-light">
                Cancelar
            </a>

            <button type="submit" class="btn btn-primary">
                Registrar familiar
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

    .form-heading {
        padding-bottom: 22px;
        border-bottom: 1px solid #EEE9DF;
        margin-bottom: 25px;
    }

    .form-heading h2 {
        font-size: 16px;
        font-weight: 600;
    }

    .form-heading p {
        font-size: 12px;
        color: #89877E;
        margin-top: 6px;
    }

    .form-section {
        margin-bottom: 27px;
    }

    .form-section h3 {
        font-size: 13px;
        color: #626B55;
        margin-bottom: 19px;
    }

    .form-group {
        margin-bottom: 19px;
        flex: 1;
    }

    .form-group label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 8px;
        color: #393832;
    }

    .form-group input,
    .form-group select {
        width: 100%;
        padding: 12px 13px;
        border: 1px solid #EAE2D6;
        border-radius: 7px;
        outline: none;
        font-family: inherit;
        font-size: 12px;
        color: #393832;
        background: white;
    }

    .form-group input:focus,
    .form-group select:focus {
        border-color: #78816A;
    }

    .form-row {
        display: flex;
        gap: 18px;
    }

    .help-text {
        display: block;
        color: #89877E;
        font-size: 10px;
        margin-top: 8px;
        line-height: 1.6;
    }

    .field-error {
        display: block;
        color: #A34D42;
        font-size: 11px;
        margin-top: 6px;
    }

    .alert {
        padding: 14px 17px;
        border-radius: 7px;
        margin-bottom: 20px;
        font-size: 12px;
    }

    .alert-error {
        background: #F8EDEA;
        color: #984E43;
    }

    .alert ul {
        padding-left: 20px;
        margin-top: 7px;
    }

    .information-notice {
        background: #F5F2EA;
        border-left: 3px solid #B69B70;
        padding: 16px;
        border-radius: 5px;
        margin: 25px 0;
    }

    .information-notice strong {
        font-size: 12px;
    }

    .information-notice p {
        color: #77756D;
        font-size: 11px;
        line-height: 1.7;
        margin-top: 6px;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding-top: 20px;
        border-top: 1px solid #EEE9DF;
    }

    .btn {
        display: inline-block;
        padding: 11px 17px;
        border-radius: 7px;
        text-decoration: none;
        border: none;
        cursor: pointer;
        font-family: inherit;
        font-size: 12px;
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

    @media(max-width: 650px) {
        .page-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .form-card {
            padding: 18px;
        }

        .form-row {
            flex-direction: column;
            gap: 0;
        }

        .form-actions {
            flex-direction: column-reverse;
        }

        .form-actions .btn {
            text-align: center;
        }
    }
</style>

@endsection
