<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserManagementController;
// Route::get('/', function () {
//     return view('admin-login');
// });
Route::post('/login',[AdminController::class,"getLoginDetailsUsingAjax"]);
Route::get('/',[UserManagementController::class,"homePage"]);
