<?php

namespace App\Http\Controllers;

use App\Models\Fallecido;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FallecidoController extends Controller
{
    /**
     * Verificar que solamente el administrador pueda ingresar.
     */
    private function verificarAdministrador(): void
    {
        abort_unless(
            auth()->check() && auth()->user()->isAdministrator(),
            403,
            'No tienes autorización para acceder a este módulo.'
        );
    }

    /**
     * Mostrar todos los fallecidos registrados.
     */
    public function index(Request $request)
    {
        $this->verificarAdministrador();

        $consulta = Fallecido::with('administrador')
            ->orderByDesc('created_at');

        if ($request->filled('buscar')) {
            $buscar = $request->buscar;

            $consulta->where(function ($query) use ($buscar) {
                $query->where('nombres', 'like', "%{$buscar}%")
                    ->orWhere('apellidos', 'like', "%{$buscar}%")
                    ->orWhere('numero_nicho', 'like', "%{$buscar}%");
            });
        }

        $fallecidos = $consulta->paginate(10)->withQueryString();

        return view('admin.fallecidos.index', compact('fallecidos'));
    }

    /**
     * Mostrar el formulario de registro.
     */
    public function create()
    {
        $this->verificarAdministrador();

        return view('admin.fallecidos.create');
    }

    /**
     * Guardar un nuevo fallecido.
     */
    public function store(Request $request)
    {
        $this->verificarAdministrador();

        $datos = $request->validate([
            'nombres' => ['required', 'string', 'max:150'],
            'apellidos' => ['required', 'string', 'max:150'],
            'fecha_nacimiento' => [
                'nullable',
                'date',
                'before:fecha_fallecimiento',
            ],
            'fecha_fallecimiento' => [
                'required',
                'date',
                'before_or_equal:today',
            ],
            'biografia' => ['nullable', 'string'],
            'fotografia' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
            'seccion' => ['nullable', 'string', 'max:100'],
            'sector' => ['nullable', 'string', 'max:100'],
            'pabellon' => ['nullable', 'string', 'max:100'],
            'fila' => ['nullable', 'string', 'max:50'],
            'numero_nicho' => ['nullable', 'string', 'max:50'],
        ], [
            'nombres.required' => 'Los nombres son obligatorios.',
            'apellidos.required' => 'Los apellidos son obligatorios.',
            'fecha_fallecimiento.required' => 'La fecha de fallecimiento es obligatoria.',
            'fecha_fallecimiento.before_or_equal' => 'La fecha de fallecimiento no puede ser futura.',
            'fecha_nacimiento.before' => 'La fecha de nacimiento debe ser anterior al fallecimiento.',
            'fotografia.image' => 'El archivo debe ser una imagen.',
            'fotografia.mimes' => 'La fotografía debe ser JPG, JPEG, PNG o WEBP.',
            'fotografia.max' => 'La fotografía no debe superar los 5 MB.',
        ]);

        if ($request->hasFile('fotografia')) {
            $datos['fotografia'] = $request->file('fotografia')
                ->store('fallecidos', 'public');
        }

        $datos['registrado_por'] = auth()->id();
        $datos['is_active'] = true;

        Fallecido::create($datos);

        return redirect()
            ->route('admin.fallecidos.index')
            ->with('success', 'La persona fallecida fue registrada correctamente.');
    }

    /**
     * Mostrar la información de un fallecido.
     */
    public function show(Fallecido $fallecido)
    {
        $this->verificarAdministrador();

        $fallecido->load('administrador');

        return view('admin.fallecidos.show', compact('fallecido'));
    }

    /**
     * Mostrar el formulario de edición.
     */
    public function edit(Fallecido $fallecido)
    {
        $this->verificarAdministrador();

        return view('admin.fallecidos.edit', compact('fallecido'));
    }

    /**
     * Actualizar los datos de un fallecido.
     */
    public function update(Request $request, Fallecido $fallecido)
    {
        $this->verificarAdministrador();

        $datos = $request->validate([
            'nombres' => ['required', 'string', 'max:150'],
            'apellidos' => ['required', 'string', 'max:150'],
            'fecha_nacimiento' => [
                'nullable',
                'date',
                'before:fecha_fallecimiento',
            ],
            'fecha_fallecimiento' => [
                'required',
                'date',
                'before_or_equal:today',
            ],
            'biografia' => ['nullable', 'string'],
            'fotografia' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
            'seccion' => ['nullable', 'string', 'max:100'],
            'sector' => ['nullable', 'string', 'max:100'],
            'pabellon' => ['nullable', 'string', 'max:100'],
            'fila' => ['nullable', 'string', 'max:50'],
            'numero_nicho' => ['nullable', 'string', 'max:50'],
        ]);

        if ($request->hasFile('fotografia')) {
            if ($fallecido->fotografia) {
                Storage::disk('public')->delete($fallecido->fotografia);
            }

            $datos['fotografia'] = $request->file('fotografia')
                ->store('fallecidos', 'public');
        }

        $fallecido->update($datos);

        return redirect()
            ->route('admin.fallecidos.index')
            ->with('success', 'Los datos fueron actualizados correctamente.');
    }

    /**
     * Desactivar un registro sin eliminarlo definitivamente.
     */
    public function destroy(Fallecido $fallecido)
    {
        $this->verificarAdministrador();

        $fallecido->update([
            'is_active' => false,
        ]);

        return redirect()
            ->route('admin.fallecidos.index')
            ->with('success', 'El registro fue desactivado correctamente.');
    }
}
