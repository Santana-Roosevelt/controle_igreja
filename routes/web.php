<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\MembroController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\VisitanteController;

Route::redirect('/', '/login');

Route::get('/login', [LoginController::class, 'showLoginForm'])
    ->name('login');

Route::post('/login', [LoginController::class, 'login']);

Route::get('/forgot-password', function () {
    return redirect()
        ->route('login')
        ->with(
            'status',
            'Entre em contato com o administrador para redefinir sua senha.'
        );
})->name('password.request');

Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::resource('membros', MembroController::class);

    // Transformar visitante em membro
    Route::post(
        '/visitantes/{visitante}/tornar-membro',
        [VisitanteController::class, 'tornarMembro']
    )->name('visitantes.tornar-membro');

    Route::resource('visitantes', VisitanteController::class);
});
