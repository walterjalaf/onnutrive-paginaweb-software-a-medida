<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PlanController;
use App\Http\Controllers\Admin\SnackController;
use App\Http\Controllers\Admin\BudinController;
use App\Http\Controllers\Admin\PostreController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


