<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

//rutas del medico

Route::get('/admin/medico', [App\Http\Controllers\MedicoController::class, 'index'])
->name('admin.medico.index')->middleware('auth');
Route::get('/admin/medico/create', [App\Http\Controllers\MedicoController::class, 'create'])
->name('admin.medico.create')->middleware('auth');
Route::post('/admin/medico', [App\Http\Controllers\MedicoController::class, 'store'])
->name('admin.medico.store')->middleware('auth');  