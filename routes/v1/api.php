<?php

use App\Http\Controllers\admins;
use App\Http\Controllers\foodscontroller;
use App\Http\Controllers\sefareshcontroller;
use App\Http\Controllers\usercontroller;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - v1
|--------------------------------------------------------------------------
*/

// ثبت ادمین و صدور token
Route::get('/admin/{admin}/token', [admins::class, 'createToken']);
Route::post('/admins/store', [admins::class, 'store']);

// غذاها
Route::post('/foods/store', [foodscontroller::class, 'store']);
Route::get('/foods/{foods}/show', [foodscontroller::class, 'show']);
Route::put('/foods/{foods}/update', [foodscontroller::class, 'update']);
Route::delete('/foods/{foods}/destroy', [foodscontroller::class, 'destroy']);

// کاربران
Route::post('/user/store', [usercontroller::class, 'store']);
Route::get('/user/{user}/show', [usercontroller::class, 'show']);
Route::put('/user/{user}/update', [usercontroller::class, 'update']);
Route::delete('/user/{user}/destroy', [usercontroller::class, 'destroy']);

// سفارشات
Route::post('/sefaresh/store', [sefareshcontroller::class, 'store']);
Route::get('/sefaresh/{sefaresh}/show', [sefareshcontroller::class, 'show']);
Route::match(['put', 'patch', 'post'], '/sefaresh/{sefaresh}/update', [sefareshcontroller::class, 'update']);
Route::delete('/sefaresh/{sefaresh}/destroy', [sefareshcontroller::class, 'destroy']);

// فقط ادمینهای دارای token
Route::middleware('auth:sanctum')->group(function () {
    Route::put('/admin/{admin}/update', [admins::class, 'update']);
    Route::post('/admin/store', [admins::class, 'store']);
    Route::get('/admin/{admin}/show', [admins::class, 'show']);
    Route::delete('/admin/{admin}/destroy', [admins::class, 'destroy']);
});
