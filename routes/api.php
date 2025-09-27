<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LobbyController;
use App\Http\Controllers\API\ApiController;


Route::get('/lobby',[LobbyController::class,'index'])->middleware('auth:sanctum');

require __DIR__.'/auth.php';
