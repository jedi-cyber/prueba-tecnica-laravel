<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\EmailController;
use Illuminate\Support\Facades\Route;

// Rutas públicas (accesibles sin autenticación)
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

/** Rutas de autenticacion */
// Ruta de login
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

// Ruta de logout
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/**  Grupo de rutas protegidas para admin (módulo usuarios) */
// Rutas protegidas (requieren autenticación)
Route::middleware(['auth', 'can:admin'])->group(function () {
    Route::resource('users', UserController::class)->except(['show']);
    // Para la carga de estados y ciudades vía AJAX
    Route::get('/estados/{pais_id}', [UserController::class, 'getEstados'])->name('get.estados');
    Route::get('/ciudades/{estado_id}', [UserController::class, 'getCiudades'])->name('get.ciudades');
    // DataTable server-side
    Route::get('/users-data', [UserController::class, 'getData'])->name('users.data');
});

/** Grupo de rutas protegidas para usuarios autenticados (módulo emails) */
Route::middleware('auth')->group(function () {
    // Ruta del dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::resource('emails', EmailController::class)->only(['index', 'create', 'store']);
    Route::get('/emails-data', [EmailController::class, 'getData'])->name('emails.data');
});