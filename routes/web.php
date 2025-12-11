<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\OrcamentoController;
use App\Http\Controllers\ItemOrcamentoController; // <-- FALTAVA ISSO

Route::get('/', function () {
    return view('welcome');
});

Route::resource('clientes', ClienteController::class);
Route::resource('orcamentos', OrcamentoController::class);

// ROTAS DE ITENS DO ORÇAMENTO
Route::get('/orcamentos/{id}/itens/create', [ItemOrcamentoController::class, 'create'])->name('itens.create');
Route::post('/orcamentos/{id}/itens', [ItemOrcamentoController::class, 'store'])->name('itens.store');
Route::delete('/itens/{id}', [ItemOrcamentoController::class, 'destroy'])->name('itens.destroy');
