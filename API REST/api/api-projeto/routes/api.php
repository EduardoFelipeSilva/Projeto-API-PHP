<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CadastroController;

Route::post('/estudante',[CadastroController::class, 'store']);
