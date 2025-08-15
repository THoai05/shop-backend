<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\AccountAttributeController;
use App\Http\Controllers\AccountImageController;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->group(function () {
    //Accounts(admin)
    Route::middleware('role:admin')->group(function () {
        Route::apiResource('games', GameController::class);
        Route::apiResource('accounts', AccountController::class);
        Route::apiResource('account-attributes', AccountAttributeController::class);
        Route::apiResource('account-images', AccountImageController::class);
        Route::post('/admin/register', [AuthController::class, 'adminRegister']);
    });

    //Orders(user login)
    Route::post('orders', [OrderController::class, 'store']);
    Route::get('order/{id}', [OrderController::class, 'show']);

    //Payments
    Route::post('payments', [PaymentController::class, 'store']);

    //
    Route::post('/logout', [AuthController::class, 'logout']);
});

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login'])->name('login');
