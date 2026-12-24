@extends('layouts.admin')

@section('title', 'Gestión de familiares')

@section('content')

<div class="page-header">
    <div>
        <h1>Gestión de familiares</h1>
        <p>Administra las cuentas de los familiares vinculados a MEMORIA ETERNA.</p>
    </div>

    <a href="{{ route('admin.familiares.create') }}" class="btn btn-primary">
        Registrar familiar
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="card">

    <div class="card-header">
        <div>
            <h2>Cuentas familiares</h2>
            <p>Consulta, edita y administra los accesos familiares.</p>
        </div>

        <span class="badge">
            {{ $familiares->total() }} registros
        </span>
    </div>

    <form action="{{ route('admin.familiares.index') }}" method="GET" class="search-form">
        <input
            type="text"
            name="buscar"
            value="{{ request('buscar') }}"
            placeholder="Buscar por nombre o correo electrónico..."
        >

        <button type="submit" class="btn btn-secondary">Buscar</button>

        @if(request('buscar'))
            <a href="{{ route('admin.familiares.index') }}" class="btn btn-light">
                Limpiar
            </a>
        @endif
    </form>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Familiar</th>
                    <th>Correo electrónico</th>
                    <th>Persona vinculada</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
                @forelse($familiares as $familiar)
                    <tr>
                        <td>
                            <strong>{{ $familiar->name }}</strong>
                        </td>

                        <td>{{ $familiar->email }}</td>

                        <td>
                            @if($familiar->fallecido)
                                {{ $familiar->fallecido->nombres }}
                                {{ $familiar->fallecido->apellidos }}
                            @else
                                <span class="text-muted">Sin vincular</span>
                            @endif
                        </td>

                        <td>
                            @if($familiar->is_active)
                                <span class="status-active">Activa</span>
                            @else
                                <span class="status-inactive">Desactivada</span>
                            @endif
                        </td>

                        <td>
                            <div class="action-buttons">

                                <a
                                    href="{{ route('admin.familiares.show', $familiar) }}"
                                    class="action-link"
                                >
                                    Ver
                                </a>

                                <a
                                    href="{{ route('admin.familiares.edit', $familiar) }}"
                                    class="action-link"
                                >
                                    Editar
                                </a>

                                <form
                                    action="{{ route('admin.familiares.destroy', $familiar) }}"
                                    method="POST"
                                    onsubmit="return confirm('¿Deseas cambiar el estado de esta cuenta familiar?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="action-link">
                                        {{ $familiar->is_active ? 'Desactivar' : 'Activar' }}
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="empty-state">
                            No hay cuentas familiares registradas todavía.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-container">
        {{ $familiares->links() }}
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

    .page-header p,
    .card-header p {
        color: #89877E;
        font-size: 12px;
        margin-top: 7px;
    }

    .btn {
        display: inline-block;
        padding: 11px 16px;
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

    .btn-secondary {
        background: #626B55;
        color: white;
    }

    .btn-light {
        background: #EAE2D6;
        color: #393832;
    }

    .card {
        background: white;
        border: 1px solid #EEE9DF;
        border-radius: 11px;
        padding: 24px;
    }

    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 22px;
    }

    .card-header h2 {
        font-size: 15px;
        font-weight: 600;
    }

    .badge {
        background: #F0EFE8;
        color: #626B55;
        padding: 7px 11px;
        border-radius: 20px;
        font-size: 11px;
    }

    .search-form {
        display: flex;
        gap: 9px;
        margin-bottom: 22px;
        flex-wrap: wrap;
    }

    .search-form input {
        flex: 1;
        min-width: 220px;
        padding: 11px 13px;
        border: 1px solid #EAE2D6;
        border-radius: 7px;
        font-family: inherit;
        font-size: 12px;
        outline: none;
    }

    .search-form input:focus {
        border-color: #78816A;
    }

    .table-responsive {
        width: 100%;
        overflow-x: auto;
    }

    .data-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 700px;
    }

    .data-table th {
        background: #F8F6F1;
        color: #77756D;
        font-size: 10px;
        text-align: left;
        padding: 13px 12px;
        font-weight: 600;
    }

    .data-table td {
        padding: 15px 12px;
        border-bottom: 1px solid #F0ECE4;
        font-size: 11px;
        color: #55534C;
    }

    .data-table td strong {
        color: #393832;
    }

    .text-muted {
        color: #A09D94;
        font-style: italic;
    }

    .status-active,
    .status-inactive {
        display: inline-block;
        padding: 6px 9px;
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

    .action-buttons {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .action-link {
        color: #626B55;
        text-decoration: none;
        background: none;
        border: none;
        cursor: pointer;
        font-family: inherit;
        font-size: 11px;
    }

    .action-link:hover {
        text-decoration: underline;
    }

    .empty-state {
        text-align: center;
        padding: 35px !important;
        color: #89877E !important;
    }

    .pagination-container {
        margin-top: 20px;
    }

    .alert {
        padding: 13px 16px;
        border-radius: 7px;
        margin-bottom: 18px;
        font-size: 12px;
    }

    .alert-success {
        background: #E9F0E5;
        color: #536A49;
    }

    @media(max-width: 650px) {
        .page-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .card {
            padding: 15px;
        }
    }
</style>

@endsection
