<?php

use App\Http\Controllers\ActaController;
use App\Http\Controllers\AsistenciaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentoController;
use App\Http\Controllers\MiAsistenciaController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReunionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Rutas de prueba para visualizar datos (temporal - eliminar en producción)
Route::get('/test/datos', function () {
    return [
        'usuarios' => [
            'total' => \App\Models\User::count(),
            'secretarios' => \App\Models\User::secretarios()->count(),
            'miembros' => \App\Models\User::miembros()->count(),
            'activos' => \App\Models\User::activos()->count(),
        ],
        'reuniones' => [
            'total' => \App\Models\Reunion::count(),
            'programadas' => \App\Models\Reunion::programadas()->count(),
            'finalizadas' => \App\Models\Reunion::finalizadas()->count(),
        ],
        'asistencias' => \App\Models\Asistencia::count(),
        'actas' => [
            'total' => \App\Models\Acta::count(),
            'aprobadas' => \App\Models\Acta::aprobadas()->count(),
            'borradores' => \App\Models\Acta::borradores()->count(),
        ],
        'documentos' => [
            'total' => \App\Models\Documento::count(),
            'resoluciones' => \App\Models\Documento::resoluciones()->count(),
            'curriculos' => \App\Models\Documento::curriculos()->count(),
        ],
    ];
})->name('test.datos');

Route::get('/test/usuarios', function () {
    $usuarios = \App\Models\User::withCount(['asistencias', 'documentos'])
        ->orderBy('rol')
        ->orderBy('name')
        ->get();
    
    return view('test.usuarios', compact('usuarios'));
})->name('test.usuarios');

Route::get('/test/reuniones', function () {
    $reuniones = \App\Models\Reunion::with(['creador', 'acta', 'asistencias'])
        ->withCount('asistencias')
        ->ordenadasPorFecha('desc')
        ->get();
    
    return view('test.reuniones', compact('reuniones'));
})->name('test.reuniones');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'active', 'verified'])
    ->name('dashboard');

Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Rutas de Reuniones (todos los usuarios autenticados pueden ver, solo secretarios pueden crear/editar/eliminar)
    Route::resource('reuniones', ReunionController::class)->parameters([
        'reuniones' => 'reunion'
    ]);
    
    // Rutas de Asistencias (solo secretarios pueden marcar/editar asistencias)
    Route::middleware('secretario')->group(function () {
        Route::get('/reuniones/{reunion}/asistencias/create', [AsistenciaController::class, 'create'])->name('asistencias.create');
        Route::post('/reuniones/{reunion}/asistencias', [AsistenciaController::class, 'store'])->name('asistencias.store');
        Route::put('/asistencias/{asistencia}', [AsistenciaController::class, 'update'])->name('asistencias.update');
        Route::delete('/asistencias/{asistencia}', [AsistenciaController::class, 'destroy'])->name('asistencias.destroy');
    });
    
    // Rutas para ver historial personal de asistencias (todos los usuarios)
    Route::get('/mis-asistencias', [MiAsistenciaController::class, 'index'])->name('mis-asistencias.index');
    
    // Rutas de Actas (todos pueden ver, solo secretarios pueden crear/editar/eliminar)
    Route::resource('actas', ActaController::class)->parameters(['actas' => 'acta']);
    
    // Ruta de descarga de PDF (todos los usuarios autenticados)
    Route::get('/actas/{acta}/download', [ActaController::class, 'download'])->name('actas.download');
    
    // Rutas especiales de actas (solo secretarios)
    Route::middleware('secretario')->group(function () {
        Route::post('/actas/{acta}/approve', [ActaController::class, 'approve'])->name('actas.approve');
    });

    // Rutas de Documentos (todos pueden ver, solo secretarios pueden crear/editar/eliminar)
    Route::resource('documentos', DocumentoController::class)->parameters(['documentos' => 'documento']);
    
    // Ruta de descarga de documentos (todos los usuarios autenticados)
    Route::get('/documentos/{documento}/download', [DocumentoController::class, 'download'])->name('documentos.download');

    // Rutas de Administración de Usuarios (solo administradores)
    Route::middleware('admin')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
        Route::patch('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');
    });
});

// Rutas de prueba para middleware y policies (temporal - eliminar en producción)
Route::middleware(['auth', 'active'])->group(function () {
    // Ruta solo para secretarios
    Route::get('/test/secretario', function () {
        return [
            'mensaje' => 'Acceso permitido',
            'usuario' => auth()->user()->name,
            'rol' => auth()->user()->rol,
        ];
    })->middleware('secretario')->name('test.secretario');

    // Rutas de prueba para policies
    Route::get('/test/policy/reunion/{reunion}', function (\App\Models\Reunion $reunion) {
        $user = auth()->user();
        return [
            'reunion' => $reunion->titulo,
            'usuario' => $user->name,
            'puede_ver' => $user->can('view', $reunion),
            'puede_editar' => $user->can('update', $reunion),
            'puede_eliminar' => $user->can('delete', $reunion),
        ];
    })->name('test.policy.reunion');

    Route::get('/test/policy/acta/{acta}', function (\App\Models\Acta $acta) {
        $user = auth()->user();
        return [
            'acta' => $acta->codigo_acta,
            'usuario' => $user->name,
            'puede_ver' => $user->can('view', $acta),
            'puede_editar' => $user->can('update', $acta),
            'puede_aprobar' => $user->can('approve', $acta),
        ];
    })->name('test.policy.acta');
});

require __DIR__.'/auth.php';
