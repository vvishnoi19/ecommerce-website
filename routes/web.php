<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BasicsController;

Route::post('/login',[AdminController::class,"getLoginDetailsUsingAjax"]);
Route::get('/',[UserManagementController::class,"homePage"]);

// Basics
Route::get('/',[BasicsController::class,"pageView"]);
Route::post('/update-status',[BasicsController::class,"updateStatus"]);