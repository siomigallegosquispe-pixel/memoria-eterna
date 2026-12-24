<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Fallecido;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class FamiliarController extends Controller
{
    /**
     * Verificar que solamente el administrador ingrese.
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
     * Mostrar las cuentas familiares.
     */
    public function index(Request $request)
    {
        $this->verificarAdministrador();

        $consulta = User::with('fallecido')
            ->where('role', 'familiar')
            ->orderByDesc('created_at');

        if ($request->filled('buscar')) {
            $buscar = $request->buscar;

            $consulta->where(function ($query) use ($buscar) {
                $query->where('name', 'like', "%{$buscar}%")
                    ->orWhere('email', 'like', "%{$buscar}%");
            });
        }

        $familiares = $consulta->paginate(10)->withQueryString();

        return view('admin.familiares.index', compact('familiares'));
    }

    /**
     * Mostrar formulario para registrar un familiar.
     */
    public function create()
    {
        $this->verificarAdministrador();

        $fallecidos = Fallecido::where('is_active', true)
            ->orderBy('apellidos')
            ->orderBy('nombres')
            ->get();

        return view('admin.familiares.create', compact('fallecidos'));
    }

    /**
     * Registrar una nueva cuenta familiar.
     */
    public function store(Request $request)
    {
        $this->verificarAdministrador();

        $datos = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'fallecido_id' => [
                'nullable',
                'integer',
                'exists:fallecidos,id',
            ],
        ], [
            'name.required' => 'El nombre del familiar es obligatorio.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Ingresa un correo electrónico válido.',
            'email.unique' => 'Este correo ya está registrado.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
            'fallecido_id.exists' => 'La persona fallecida seleccionada no existe.',
        ]);

        User::create([
            'name' => $datos['name'],
            'email' => $datos['email'],
            'password' => Hash::make($datos['password']),
            'role' => 'familiar',
            'is_active' => true,
            'fallecido_id' => $datos['fallecido_id'] ?? null,
        ]);

        return redirect()
            ->route('admin.familiares.index')
            ->with('success', 'La cuenta familiar fue creada correctamente.');
    }

    /**
     * Mostrar información de un familiar.
     */
    public function show(User $familiar)
    {
        $this->verificarAdministrador();

        abort_unless($familiar->isFamilyMember(), 404);

        $familiar->load('fallecido');

        return view('admin.familiares.show', compact('familiar'));
    }

    /**
     * Mostrar formulario para editar un familiar.
     */
    public function edit(User $familiar)
    {
        $this->verificarAdministrador();

        abort_unless($familiar->isFamilyMember(), 404);

        $fallecidos = Fallecido::where('is_active', true)
            ->orderBy('apellidos')
            ->orderBy('nombres')
            ->get();

        return view('admin.familiares.edit', compact(
            'familiar',
            'fallecidos'
        ));
    }

    /**
     * Actualizar información de un familiar.
     */
    public function update(Request $request, User $familiar)
    {
        $this->verificarAdministrador();

        abort_unless($familiar->isFamilyMember(), 404);

        $datos = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($familiar->id),
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'fallecido_id' => [
                'nullable',
                'integer',
                'exists:fallecidos,id',
            ],
        ]);

        $familiar->name = $datos['name'];
        $familiar->email = $datos['email'];
        $familiar->fallecido_id = $datos['fallecido_id'] ?? null;

        if (!empty($datos['password'])) {
            $familiar->password = Hash::make($datos['password']);
        }

        $familiar->save();

        return redirect()
            ->route('admin.familiares.index')
            ->with('success', 'Los datos del familiar fueron actualizados.');
    }

    /**
     * Activar o desactivar una cuenta familiar.
     */
    public function destroy(User $familiar)
    {
        $this->verificarAdministrador();

        abort_unless($familiar->isFamilyMember(), 404);

        $familiar->update([
            'is_active' => !$familiar->is_active,
        ]);

        $mensaje = $familiar->is_active
            ? 'La cuenta familiar fue activada correctamente.'
            : 'La cuenta familiar fue desactivada correctamente.';

        return redirect()
            ->route('admin.familiares.index')
            ->with('success', $mensaje);
    }
}
