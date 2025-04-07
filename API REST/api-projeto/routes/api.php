<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CadastroController;

Route::post('/estudante',[CadastroController::class, 'store']);

Route::get('/estudante/{id}',[CadastroController::class, 'show']);

Route::get('/estudante/{id}',[CadastroController::class, 'exibirEstudante']);

route::put('/estudante/{id}', [CadastroController::class,'update']);

route::delete('/estudante/{id}', [CadastroController::class,'destroy']);