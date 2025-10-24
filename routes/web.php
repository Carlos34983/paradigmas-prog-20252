<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/painel', function () {
    return 'Acesso ao painel autorizado!';
})->middleware(['auth', 'check.license']);

Route::get('/admin', function () {
    return 'Área administrativa!';
})->middleware(['auth', 'check.permissions:admin']);

Route::get('/financeiro', function () {
    return 'Área financeira!';
})->middleware(['auth', 'check.permissions:finance']);