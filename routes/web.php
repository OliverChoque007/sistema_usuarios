<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UsuarioController;

Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('auth.login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('admin')->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
    Route::get('/admin/crear', [AdminController::class, 'crear'])->name('admin.crear');
    Route::post('/admin/guardar', [AdminController::class, 'guardar'])->name('admin.guardar');
    Route::get('/admin/editar/{id}', [AdminController::class, 'editar'])->name('admin.editar');
    Route::post('/admin/actualizar/{id}', [AdminController::class, 'actualizar'])->name('admin.actualizar');
    Route::get('/admin/eliminar/{id}', [AdminController::class, 'eliminar'])->name('admin.eliminar');
});

Route::middleware('usuario')->group(function () {
    Route::get('/perfil', [UsuarioController::class, 'perfil'])->name('usuario.perfil');
});