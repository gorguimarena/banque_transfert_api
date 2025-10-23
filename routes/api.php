<?php

use App\Http\Controllers\CompteController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::prefix('comptes')->group(function (){
     Route::get('/', [CompteController::class, 'index']);
     Route::get('/{compte}', [CompteController::class, 'show']);
     Route::post('/', [CompteController::class, 'store']);
     Route::put('/{compte}', [CompteController::class, 'update']);
     Route::patch('/{compte}', [CompteController::class, 'update']);
});



