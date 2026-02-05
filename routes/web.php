<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaginaController;

// Ruta /hola que devuelve un texto
Route::get('/hola', function () {
    return "Welcome back, Endministrator";
});

// Ruta /usuario/{nombre} que devuelve un saludo personalizado
Route::get('/usuario/{nombre}', function ($nombre) {
    return "Hola, $nombre";
});

// Ruta /suma/{a}/{b} que devuelve la suma de dos números
Route::get('/suma/{a}/{b}', function ($a, $b) {
    return $a + $b;
});

// Ruta para la página de inicio
Route::get('/inicio', [PaginaController::class, 'inicio']);

// Ruta para la página de contacto
Route::get('/contacto', [PaginaController::class, 'contacto']);
