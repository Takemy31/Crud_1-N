<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TurmaController;
use App\Http\Controllers\AlunoController;

Route::resource('turmas', TurmaController::class);
Route::resource('alunos', AlunoController::class);

Route::get('/', function () {
    return view('welcome');
});
