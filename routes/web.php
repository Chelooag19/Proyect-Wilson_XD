<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RetroOS;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PanelController;
use App\Http\Controllers\MusicaController;


Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::get('/registro', [AuthController::class, 'showRegister'])->name('registro');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/registro', [AuthController::class, 'register'])->name('registro.post');

Route::middleware('auth')->group(function () {

    Route::get('/', [RetroOS::class, 'inicio'])->name('os.inicio');
    Route::get('/musica', [RetroOS::class, 'musica'])->name('os.musica');
    Route::get('/juegos', [RetroOS::class, 'juegos'])->name('os.juegos');
    Route::get('/lares', [MusicaController::class, 'lares'])->name('os.lares');
    Route::post('/lares/descargar/{id}', [MusicaController::class, 'descargar'])->name('lares.descargar');
    Route::get('/musica', [MusicaController::class, 'biblioteca'])->name('os.musica');
    Route::post('/musica/eliminar/{id}', [MusicaController::class, 'eliminar'])->name('musica.eliminar');
    Route::get('/panel', [PanelController::class, 'index'])->name('panel.index');
    Route::post('/panel/update', [PanelController::class, 'update'])->name('panel.update');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
