<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CarrosController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\AgendamentoController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'store'])->name('login.store');
Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

Route::get('/carros/{carro}/agendar', [AgendamentoController::class, 'form'])->name('agendamentos.create');
Route::post('/carros/{carro}/agendar', [AgendamentoController::class, 'store'])->name('agendamentos.store');
Route::post('/carros/{carro}/finalizar', [AgendamentoController::class, 'finalizar'])->name('agendamentos.finalizar');

Route::resource('carros', CarrosController::class);