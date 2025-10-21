<?php
use App\Http\Controllers\JWTAuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CrmController;

Route::post('register', [JWTAuthController::class, 'register']);
Route::post('login', [JWTAuthController::class, 'login']);
Route::post('logout', [JWTAuthController::class, 'logout']);
Route::get('users/', [UserController::class,"test_db"]);

Route::middleware('auth:api')->group(function () {
    Route::get('me', [JWTAuthController::class, 'me']);
    Route::get('check-token', [JWTAuthController::class, 'check_token']);
    Route::post('saveRole',[UserController::class,"save_role"]);
    Route::post('savePermission',[UserController::class,"save_permission"]);
    Route::get('getRole', [UserController::class,"get_roles"]);
    Route::get('getUsers', [UserController::class,"get_users"]);
    Route::get('getPermission', [UserController::class,"get_permission"]);
    Route::get('getCustomer', [CrmController::class,"customer_pg"]);
    Route::get('getCity', [CrmController::class,"city_index"]);
    Route::get('getProduct', [CrmController::class,"product_index"]);
    Route::get('getType', [CrmController::class,"activityty_index"]);
    Route::post('saveCustomer', [CrmController::class,"customer_save"]);
    Route::post('saveCity', [CrmController::class,"city_add"]);
    Route::post('saveProduct', [CrmController::class,"product_save"]);
    Route::post('saveType', [CrmController::class,"activityty_add"]);
});
