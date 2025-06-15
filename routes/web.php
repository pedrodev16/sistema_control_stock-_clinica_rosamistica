<?php

use Dotenv\Repository\RepositoryInterface;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');
Route::get('/productos', function () {
    return view('productos');
})->name('productos');
Route::get('/entrada', function () {
    return view('entrada', ['producto_id' => null]);
})->name('entrada');
Route::get('/salida', function () {
    return view('salida');
})->name('salida');
Route::get('/transferencias', function () {
    return view('transferencias');
})->name('transferencias');

Route::get('/area', function () {
    return view('area');
})->name('area');

Route::get('/inventario', function () {
    return view('inventario');
})->name('inventario');

Route::get('/unidadmedida', function () {
    return view('unidadmedidas');
})->name('unidadmedida');
Route::get('/categorias', function () {
    return view('categorias');
})->name('categorias');

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');
Route::get('/alert', function () {
    return view('alert');
})->name('alert');
Route::get('/reponer/{id}', function ($id) {
    return view('entrada', ['producto_id' => $id]);
})->name('reponer');
