<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PlanController;
use App\Http\Controllers\Admin\SnackController;
use App\Http\Controllers\Admin\BudinController;
use App\Http\Controllers\Admin\PostreController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ClickController;

Route::get('/', [LandingController::class, 'home'])->name('home');
Route::get('/sobre-nosotros', [LandingController::class, 'about'])->name('about.public');
Route::get('/planes', [LandingController::class, 'planes'])->name('planes.public');
Route::get('/viandas', [LandingController::class, 'viandas'])->name('viandas.public');
Route::get('/viandas-empresas', [LandingController::class, 'viandasEmpresas'])->name('viandas-empresas.public');
Route::get('/eventos-empresas', [LandingController::class, 'eventos'])->name('eventos-empresas.public');

Route::get('/budines', [LandingController::class, 'budines'])->name('budines.public');
Route::get('/snacks', [LandingController::class, 'snacks'])->name('snacks.public');
Route::get('/postres', [LandingController::class, 'postres'])->name('postres.public');

Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login']);

// Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
// Route::post('register', [RegisterController::class, 'register']);

// Route::get('new', [RegisterController::class, 'createExampleUser']);


Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/marketing', [DashboardController::class, 'statistics'])->name('marketing');
    Route::get('/usuarios', [DashboardController::class, 'usuarios'])->name('usuarios');
    Route::resource('planes', PlanController::class)->parameters(['planes' => 'plan'])->names('planes');
    Route::resource('snacks', SnackController::class)->parameters(['snacks' => 'snack'])->names('snacks');
    Route::resource('budines', BudinController::class)->parameters(['budines' => 'budin'])->names('budines');
    Route::resource('postres', PostreController::class)->parameters(['postres' => 'postre'])->names('postres');

    Route::resource('usuarios', ProfileController::class)->parameters(['usuarios' => 'user'])->names('usuarios');
    
    // Rutas para el perfil del administrador
    Route::get('/profile/change-password', [ProfileController::class, 'updatePasswordForm'])->name('profile.changePassword');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.updatePassword');
});

// Ruta de Logout (Solo para usuarios autenticados)
Route::post('logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Ruta para el tracking de clicks
Route::post('/track-click', [ClickController::class, 'store'])->name('track.click');