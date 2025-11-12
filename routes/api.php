<?php
use App\Http\Controllers\JWTAuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CrmController;

Route::post('login', [JWTAuthController::class, 'login']);
Route::post('logout', [JWTAuthController::class, 'logout']);
Route::get('users/', [UserController::class,"test_db"]);

Route::middleware('auth:api')->group(function () {
    Route::get('me', [JWTAuthController::class, 'me']);
    Route::get('check-token', [JWTAuthController::class, 'check_token']);
    Route::post('saveRole',[UserController::class,"save_role"]);
    Route::get('getRole', [UserController::class,"get_roles"]);
    Route::post('saveRole', [UserController::class,"save_roles"]);
    Route::post('updateRole', [UserController::class,"update_roles"]);
    Route::get('getUsers', [UserController::class,"get_users"]);
    Route::post('register', [JWTAuthController::class, 'register']);
    Route::post('update_user', [JWTAuthController::class, 'update_user']);
    Route::get('getPermission', [UserController::class,"get_permission"]);
    Route::post('savePermission', [UserController::class,"save_permission"]);
    Route::post('updatePermission', [UserController::class,"update_permission"]);
    Route::get('getLeads', [CrmController::class,"leads_pg"]);
    Route::post('saveLeads', [CrmController::class,"leads_save"]);
    Route::get('getCustomer', [CrmController::class,"customer_pg"]);
    Route::get('getCity', [CrmController::class,"city_index"]);
    Route::get('getForms', [CrmController::class,"forms_index"]);
    Route::get('getAssignedTask', [CrmController::class,"get_tasks"]);
    Route::get('getTaskForm', [CrmController::class,"get_forms"]);
    Route::get('getFormsList/{id}', [CrmController::class,"getFormsList"]);
    Route::get('getQuestionList/{id}', [CrmController::class,"getQuestionList"]);
    Route::post('saveform', [CrmController::class,"save_form"]);
    Route::post('saveFormsAnswer', [CrmController::class,"save_form_respo"]);
    Route::get('getType', [CrmController::class,"activityty_index"]);
    Route::post('saveCustomer', [CrmController::class,"customer_save"]);
    Route::post('updateCustomer', [CrmController::class,"customer_update"]);
    Route::post('deleteCustomer', [CrmController::class,"customer_delete"]);
    Route::post('saveCity', [CrmController::class,"city_add"]);
    Route::post('saveProduct', [CrmController::class,"product_save"]);
    Route::post('saveType', [CrmController::class,"activityty_add"]);
    Route::post('updateType', [CrmController::class,"activityty_update"]);
    Route::post('exportReport', [CrmController::class,"exportReport"]);
});
