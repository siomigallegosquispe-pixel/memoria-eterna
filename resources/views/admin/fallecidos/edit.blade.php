@extends('layouts.admin')

@section('content')

<style>
    .form-container {
        max-width: 1050px;
        margin: 0 auto;
    }

    .form-header {
        margin-bottom: 28px;
    }

    .form-header h1 {
        font-family: 'Playfair Display', serif;
        font-size: 30px;
        color: #393832;
        margin-bottom: 8px;
    }

    .form-header p {
        color: #77766d;
        font-size: 14px;
    }

    .form-card {
        background: #fff;
        border: 1px solid #e9e5dc;
        border-radius: 15px;
        padding: 30px;
        box-shadow: 0 5px 20px rgba(57,56,50,.04);
    }

    .section-title {
        color: #626b55;
        font-size: 16px;
        font-weight: 700;
        margin: 10px 0 20px;
        padding-bottom: 12px;
        border-bottom: 1px solid #eeeae2;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }

    .form-group {
        margin-bottom: 18px;
    }

    .form-group.full {
        grid-column: 1 / -1;
    }

    .form-group label {
        display: block;
        color: #49483f;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .form-group input,
    .form-group textarea {
        width: 100%;
        border: 1px solid #dedbd2;
        border-radius: 8px;
        padding: 12px 13px;
        font-family: inherit;
        font-size: 14px;
        color: #393832;
        background: #fff;
        box-sizing: border-box;
        outline: none;
    }

    .form-group input:focus,
    .form-group textarea:focus {
        border-color: #78816a;
        box-shadow: 0 0 0 3px rgba(120,129,106,.10);
    }

    .form-group textarea {
        min-height: 120px;
        resize: vertical;
    }

    .help-text {
        display: block;
        color: #88877f;
        font-size: 12px;
        margin-top: 7px;
    }

    .error-text {
        color: #a13f36;
        font-size: 12px;
        margin-top: 6px;
    }

    .current-photo {
        width: 120px;
        height: 120px;
        object-fit: cover;
        border-radius: 10px;
        margin-bottom: 12px;
        display: block;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 25px;
        padding-top: 22px;
        border-top: 1px solid #eeeae2;
        flex-wrap: wrap;
    }

    .btn {
        display: inline-block;
        padding: 12px 20px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        border: none;
    }

    .btn-cancel {
        background: #eeeae2;
        color: #49483f;
    }

    .btn-save {
        background: #78816a;
        color: white;
    }

    @media(max-width: 650px) {
        .form-grid {
            grid-template-columns: 1fr;
        }

        .form-card {
            padding: 20px;
        }

        .form-group.full {
            grid-column: auto;
        }
    }
</style>

<div class="form-container">

    <div class="form-header">
        <h1>Editar información</h1>
        <p>Actualiza los datos de {{ $fallecido->nombres }} {{ $fallecido->apellidos }}.</p>
    </div>

    <div class="form-card">

        <form action="{{ route('admin.fallecidos.update', $fallecido) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <h3 class="section-title">Información personal</h3>

            <div class="form-grid">

                <div class="form-group">
                    <label>Nombres <span style="color:#a15e50">*</span></label>
                    <input type="text"
                           name="nombres"
                           value="{{ old('nombres', $fallecido->nombres) }}"
                           maxlength="150"
                           required>
                    @error('nombres')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Apellidos <span style="color:#a15e50">*</span></label>
                    <input type="text"
                           name="apellidos"
                           value="{{ old('apellidos', $fallecido->apellidos) }}"
                           maxlength="150"
                           required>
                    @error('apellidos')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Fecha de nacimiento</label>
                    <input type="date"
                           name="fecha_nacimiento"
                           value="{{ old('fecha_nacimiento', $fallecido->fecha_nacimiento?->format('Y-m-d')) }}">
                    @error('fecha_nacimiento')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Fecha de fallecimiento <span style="color:#a15e50">*</span></label>
                    <input type="date"
                           name="fecha_fallecimiento"
                           value="{{ old('fecha_fallecimiento', $fallecido->fecha_fallecimiento->format('Y-m-d')) }}"
                           max="{{ date('Y-m-d') }}"
                           required>
                    @error('fecha_fallecimiento')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group full">
                    <label>Biografía o semblanza</label>
                    <textarea name="biografia">{{ old('biografia', $fallecido->biografia) }}</textarea>
                    @error('biografia')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group full">
                    <label>Fotografía actual</label>

                    @if($fallecido->fotografia)
                        <img
                            src="{{ asset('storage/' . $fallecido->fotografia) }}"
                            alt="Fotografía actual"
                            class="current-photo">
                    @else
                        <p class="help-text">No hay una fotografía registrada.</p>
                    @endif

                    <label>Seleccionar una nueva fotografía</label>
                    <input type="file"
                           name="fotografia"
                           accept=".jpg,.jpeg,.png,.webp">

                    <span class="help-text">
                        Si no seleccionas otra imagen, se conservará la fotografía actual.
                        Formatos JPG, JPEG, PNG o WEBP. Máximo 5 MB.
                    </span>

                    @error('fotografia')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <h3 class="section-title">Ubicación en el cementerio</h3>

            <div class="form-grid">

                <div class="form-group">
                    <label>Sección</label>
                    <input type="text"
                           name="seccion"
                           value="{{ old('seccion', $fallecido->seccion) }}"
                           maxlength="100"
                           placeholder="Ej. Sección A">
                    @error('seccion')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Sector</label>
                    <input type="text"
                           name="sector"
                           value="{{ old('sector', $fallecido->sector) }}"
                           maxlength="100">
                    @error('sector')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Pabellón</label>
                    <input type="text"
                           name="pabellon"
                           value="{{ old('pabellon', $fallecido->pabellon) }}"
                           maxlength="100">
                    @error('pabellon')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Fila</label>
                    <input type="text"
                           name="fila"
                           value="{{ old('fila', $fallecido->fila) }}"
                           maxlength="50">
                    @error('fila')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Número de nicho</label>
                    <input type="text"
                           name="numero_nicho"
                           value="{{ old('numero_nicho', $fallecido->numero_nicho) }}"
                           maxlength="50">
                    @error('numero_nicho')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <div class="form-actions">

                <a href="{{ route('admin.fallecidos.show', $fallecido) }}"
                   class="btn btn-cancel">
                    Cancelar
                </a>

                <button type="submit" class="btn btn-save">
                    Guardar cambios
                </button>

            </div>

        </form>

    </div>

</div>

@endsection
