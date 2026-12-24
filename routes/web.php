<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\FallecidoController;
use App\Http\Controllers\FamiliarController;
use App\Http\Controllers\MemorialController;
use App\Http\Controllers\RecuerdoController;
use App\Http\Controllers\TestimonioController;
use App\Http\Controllers\CodigoQrController;
use App\Http\Controllers\AutorizacionPublicacionController;
use App\Http\Controllers\PublicacionFamiliarController;

use App\Models\Fallecido;
use App\Models\User;

// Página principal
Route::get('/', function () {

    if (auth()->check()) {

        $usuario = auth()->user();

        if ($usuario->isAdministrator()) {
            return redirect()->route('admin.dashboard');
        }

        if ($usuario->isFamilyMember()) {
            return redirect()->route('familiar.inicio');
        }

        abort(403, 'Tu cuenta no tiene autorización para ingresar.');
    }

    return redirect()->route('login');

});

// Inicio de sesión
Route::get('/login', [AuthenticatedSessionController::class, 'create'])
    ->middleware('guest')
    ->name('login');

Route::post('/login', [AuthenticatedSessionController::class, 'store'])
    ->middleware('guest')
    ->name('login.store');

// Cerrar sesión
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// Memorial público
Route::get('/memorial/{codigo}', [MemorialController::class, 'mostrar'])
    ->name('memorial.mostrar');

// Rutas para usuarios autenticados
Route::middleware('auth')->group(function () {

    // PANEL DEL ADMINISTRADOR
    Route::get('/admin/dashboard', function () {

        abort_unless(auth()->user()->isAdministrator(), 403);

        $totalFallecidos = Fallecido::count();

        $totalFamiliares = User::where('role', 'familiar')
            ->where('is_active', true)
            ->count();

        return view('admin.dashboard', compact(
            'totalFallecidos',
            'totalFamiliares'
        ));

    })->name('admin.dashboard');


    // GESTIÓN DE FALLECIDOS
    Route::resource('admin/fallecidos', FallecidoController::class)
        ->names('admin.fallecidos');

    // Mostrar código QR dentro de la ficha
    Route::get(
        '/admin/fallecidos/{fallecido}/codigo-qr/mostrar',
        [CodigoQrController::class, 'mostrar']
    )->name('admin.fallecidos.codigo-qr.mostrar');

    // Descargar código QR
    Route::get(
        '/admin/fallecidos/{fallecido}/codigo-qr',
        [CodigoQrController::class, 'descargar']
    )->name('admin.fallecidos.codigo-qr');


    // GESTIÓN DE FAMILIARES
    Route::resource('admin/familiares', FamiliarController::class)
        ->parameters(['familiares' => 'familiar'])
        ->names('admin.familiares');


    // AUTORIZACIONES DE PUBLICACIÓN
    Route::get(
        '/admin/autorizaciones',
        [AutorizacionPublicacionController::class, 'index']
    )->name('admin.autorizaciones.index');

    Route::post(
        '/admin/autorizaciones/{familiar}/autorizar',
        [AutorizacionPublicacionController::class, 'autorizar']
    )->name('admin.autorizaciones.autorizar');

    Route::patch(
        '/admin/autorizaciones/{autorizacion}/revocar',
        [AutorizacionPublicacionController::class, 'revocar']
    )->name('admin.autorizaciones.revocar');


    // MODERACIÓN DE RECUERDOS
    Route::get(
        '/admin/recuerdos',
        [RecuerdoController::class, 'index']
    )->name('admin.recuerdos.index');

    Route::patch(
        '/admin/recuerdos/{recuerdo}/aprobar',
        [RecuerdoController::class, 'aprobar']
    )->name('admin.recuerdos.aprobar');

    Route::patch(
        '/admin/recuerdos/{recuerdo}/rechazar',
        [RecuerdoController::class, 'rechazar']
    )->name('admin.recuerdos.rechazar');

    Route::delete(
        '/admin/recuerdos/{recuerdo}',
        [RecuerdoController::class, 'destroy']
    )->name('admin.recuerdos.destroy');


    // MODERACIÓN DE TESTIMONIOS
    Route::get(
        '/admin/testimonios',
        [TestimonioController::class, 'index']
    )->name('admin.testimonios.index');

    Route::patch(
        '/admin/testimonios/{testimonio}/aprobar',
        [TestimonioController::class, 'aprobar']
    )->name('admin.testimonios.aprobar');

    Route::patch(
        '/admin/testimonios/{testimonio}/rechazar',
        [TestimonioController::class, 'rechazar']
    )->name('admin.testimonios.rechazar');

    Route::delete(
        '/admin/testimonios/{testimonio}',
        [TestimonioController::class, 'destroy']
    )->name('admin.testimonios.destroy');


    // ESPACIO PRIVADO DEL FAMILIAR
    Route::get(
        '/familiar/inicio',
        [PublicacionFamiliarController::class, 'inicio']
    )->name('familiar.inicio');

    // Publicar un testimonio
    Route::post(
        '/familiar/testimonio',
        [PublicacionFamiliarController::class, 'publicarTestimonio']
    )->name('familiar.testimonio.publicar');

    // Publicar una fotografía
    Route::post(
        '/familiar/recuerdo',
        [PublicacionFamiliarController::class, 'publicarRecuerdo']
    )->name('familiar.recuerdo.publicar');

});
