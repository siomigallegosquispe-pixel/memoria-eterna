@extends('layouts.admin')

@section('title', 'Información del familiar')

@section('content')

<div class="page-header">
    <div>
        <h1>Información del familiar</h1>
        <p>Consulta los datos de la cuenta y su vinculación con el memorial.</p>
    </div>

    <a href="{{ route('admin.familiares.index') }}" class="btn btn-light">
        Volver al listado
    </a>
</div>

<div class="profile-card">

    <div class="profile-heading">
        <div class="avatar">
            {{ strtoupper(substr($familiar->name, 0, 1)) }}
        </div>

        <div>
            <h2>{{ $familiar->name }}</h2>
            <p>Cuenta familiar de MEMORIA ETERNA</p>

            @if($familiar->is_active)
                <span class="status-active">Cuenta activa</span>
            @else
                <span class="status-inactive">Cuenta desactivada</span>
            @endif
        </div>
    </div>

    <div class="information-section">

        <h3>Datos de la cuenta</h3>

        <div class="information-grid">

            <div class="information-item">
                <span>Nombre completo</span>
                <strong>{{ $familiar->name }}</strong>
            </div>

            <div class="information-item">
                <span>Correo electrónico</span>
                <strong>{{ $familiar->email }}</strong>
            </div>

            <div class="information-item">
                <span>Tipo de usuario</span>
                <strong>Familiar</strong>
            </div>

            <div class="information-item">
                <span>Estado de la cuenta</span>
                <strong>
                    {{ $familiar->is_active ? 'Activa' : 'Desactivada' }}
                </strong>
            </div>

            <div class="information-item">
                <span>Fecha de registro</span>
                <strong>{{ $familiar->created_at->format('d/m/Y H:i') }}</strong>
            </div>

        </div>

    </div>

    <div class="information-section">

        <h3>Persona fallecida vinculada</h3>

        @if($familiar->fallecido)

            <div class="memorial-box">
                <strong>
                    {{ $familiar->fallecido->nombres }}
                    {{ $familiar->fallecido->apellidos }}
                </strong>

                <p>
                    Fecha de fallecimiento:
                    {{ $familiar->fallecido->fecha_fallecimiento->format('d/m/Y') }}
                </p>

                <p>
                    Número de nicho:
                    {{ $familiar->fallecido->numero_nicho ?? 'No registrado' }}
                </p>
            </div>

        @else

            <div class="empty-box">
                Esta cuenta todavía no está vinculada a una persona fallecida.
            </div>

        @endif

    </div>

    <div class="profile-actions">

        <a
            href="{{ route('admin.familiares.edit', $familiar) }}"
            class="btn btn-primary"
        >
            Editar información
        </a>

        <a
            href="{{ route('admin.familiares.index') }}"
            class="btn btn-light"
        >
            Regresar
        </a>

    </div>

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

    .profile-card {
        background: white;
        border: 1px solid #EEE9DF;
        border-radius: 11px;
        padding: 28px;
        max-width: 850px;
    }

    .profile-heading {
        display: flex;
        align-items: center;
        gap: 17px;
        padding-bottom: 25px;
        border-bottom: 1px solid #EEE9DF;
    }

    .avatar {
        width: 65px;
        height: 65px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        background: #EAE2D6;
        color: #626B55;
        border-radius: 50%;
        font-family: 'Playfair Display', serif;
        font-size: 25px;
    }

    .profile-heading h2 {
        font-family: 'Playfair Display', serif;
        font-size: 21px;
        font-weight: 500;
    }

    .profile-heading p {
        color: #89877E;
        font-size: 11px;
        margin: 5px 0 9px;
    }

    .status-active,
    .status-inactive {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 10px;
    }

    .status-active {
        background: #E9F0E5;
        color: #536A49;
    }

    .status-inactive {
        background: #F5E9E5;
        color: #956454;
    }

    .information-section {
        padding: 25px 0;
        border-bottom: 1px solid #EEE9DF;
    }

    .information-section h3 {
        font-size: 13px;
        color: #626B55;
        margin-bottom: 20px;
    }

    .information-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 22px;
    }

    .information-item span {
        display: block;
        color: #89877E;
        font-size: 10px;
        margin-bottom: 7px;
    }

    .information-item strong {
        font-size: 12px;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .memorial-box {
        background: #F8F6F1;
        border: 1px solid #EAE2D6;
        border-radius: 8px;
        padding: 18px;
    }

    .memorial-box strong {
        font-family: 'Playfair Display', serif;
        font-size: 17px;
        color: #393832;
    }

    .memorial-box p {
        color: #77756D;
        font-size: 11px;
        margin-top: 9px;
    }

    .empty-box {
        background: #F5F2EA;
        border-left: 3px solid #B69B70;
        padding: 16px;
        color: #77756D;
        font-size: 12px;
        line-height: 1.6;
    }

    .profile-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding-top: 22px;
    }

    .btn {
        display: inline-block;
        padding: 11px 17px;
        border-radius: 7px;
        text-decoration: none;
        border: none;
        font-size: 12px;
        cursor: pointer;
    }

    .btn-primary {
        background: #78816A;
        color: white;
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

        .profile-card {
            padding: 18px;
        }

        .information-grid {
            grid-template-columns: 1fr;
        }

        .profile-actions {
            flex-direction: column;
        }

        .profile-actions .btn {
            text-align: center;
        }
    }
</style>

@endsection
