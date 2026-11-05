<?php

use App\Http\Controllers\ComentarioController;
use App\Http\Controllers\NoticiaController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('noticias.index'))->name('index');
Route::resource('noticias', NoticiaController::class);
Route::post('noticias/{noticia}/comentarios', [ComentarioController::class, 'store'])->name('comentarios.store');
Route::resource('comentarios', ComentarioController::class)->only(['update', 'destroy']);
