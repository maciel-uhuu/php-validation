<?php

use App\Http\Controllers\ClientsController;
use App\Http\Controllers\ClientDashboardController;
use App\Http\Controllers\ClientProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicClientController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Aqui é onde você pode registrar rotas web para sua aplicação.
|
*/

/**
 * Rotas Públicas
 * Acessíveis sem autenticação
 */
Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => false,
    ]);
});

// Cadastro público de clientes
Route::get('/cadastro', [PublicClientController::class, 'create'])->name('client.register');
Route::post('/cadastro', [PublicClientController::class, 'store'])->name('client.store');
Route::get('/cadastro/sucesso', [PublicClientController::class, 'success'])->name('client.register.success');

/**
 * Rotas de Administrador
 */
Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard principal do admin
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Perfil do admin
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Gerenciamento de clientes (somente admin)
    Route::resource('clients', ClientsController::class);
    Route::patch('clients/{client}/toggle-status', [ClientsController::class, 'toggleStatus'])->name('clients.toggle-status');
    Route::delete('clients-bulk-delete', [ClientsController::class, 'bulkDelete'])->name('clients.bulk-delete');
});

/**
 * Rotas de Cliente
 */
Route::middleware(['auth:client', 'client.active'])->prefix('client')->group(function () {
    // Dashboard do cliente
    Route::get('/dashboard', [ClientDashboardController::class, 'index'])->name('client.dashboard');
    
    // Perfil do cliente
    Route::get('/profile', [ClientProfileController::class, 'show'])->name('client.profile.show');
    Route::get('/profile/edit', [ClientProfileController::class, 'edit'])->name('client.profile.edit');
    Route::patch('/profile', [ClientProfileController::class, 'update'])->name('client.profile.update');
    Route::post('/logout', [\App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'destroy'])
    ->name('client.logout');
});

require __DIR__.'/auth.php';