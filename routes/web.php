<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartorioController;

// Faz a página inicial redirecionar direto para a lista de cartórios
Route::get('/', function () {
    return redirect()->route('cartorios.index');
});

Route::resource('cartorios', CartorioController::class);