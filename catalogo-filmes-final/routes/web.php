<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FilmeController;

Route::get('/', fn()=>redirect('/filmes'));
Route::get('/filmes', [FilmeController::class,'index']);
Route::get('/filmes/{id}', [FilmeController::class,'show']);
