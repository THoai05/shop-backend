<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\client\OrderController;
use App\Http\Controllers\client\ClientAccountController;
use App\Http\Controllers\client\PaymentController;
use App\Http\Controllers\admin\AdminAccountController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\client\ClientGameController;
use App\Http\Controllers\AccountAttributeController;
use App\Http\Controllers\AccountImageController;
use App\Http\Controllers\admin\AdminOrderController;
use App\Http\Controllers\admin\UserController;
use GuzzleHttp\Client;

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
        Route::apiResource('users', UserController::class);
        Route::apiResource('accounts', AdminAccountController::class);
        Route::apiResource('account-attributes', AccountAttributeController::class);
        Route::apiResource('account-images', AccountImageController::class);
        Route::apiResource('/admin/orders', AdminOrderController::class);
        Route::post('/admin/register', [AuthController::class, 'adminRegister']);
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::apiResource('games', GameController::class);
    });

    //Orders(user login)
    Route::middleware('role:user')->group(function () {
        Route::get('/orders', [OrderController::class, 'index']); // danh sách đơn hàng của user
        Route::get('/orders/{id}', [OrderController::class, 'show']); // xem chi tiết đơn hàng
        Route::post('/orders', [OrderController::class, 'store']); // tạo đơn hàng mới
        Route::post('/orders/{id}/cancel', [OrderController::class, 'cancel']); // hủy đơn
        Route::post('/client/payments', [PaymentController::class, 'store']);
        Route::get('/client/payments/top-users', [PaymentController::class, 'topUsers']);
        Route::get('client/Clientgames', [ClientGameController::class, 'index']);
        Route::get('client/accounts', [ClientAccountController::class, 'index']);
        Route::get('client/account-attributes', [AccountAttributeController::class, 'index']);
        Route::get('client/account-images', [AccountImageController::class, 'index']);
        //Payments
        Route::post('/logout', [AuthController::class, 'logout']);
    });
});

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login'])->name('login');
