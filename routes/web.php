<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\CommandeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\PanierController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/menu', [MenuController::class, 'index'])->name('menu');

Route::get('/reservation', function () {
    return view('reservation');
})->name('reservation.form');

Route::post('/reservation', [ReservationController::class, 'store'])->name('reservation.store');

Route::middleware(['auth'])->group(function () {

    Route::get('/commande', [CommandeController::class, 'create'])->name('commande.create');
    Route::post('/commande', [CommandeController::class, 'store'])->name('commande.store');
    Route::get('/commande/confirmation', [CommandeController::class, 'confirmation'])->name('commande.confirmation');
    Route::post('/commande/validation', [CommandeController::class, 'validationCommande'])->name('commande.validation');

    Route::get('/commande/details/{commande}', [CommandeController::class, 'details'])->name('commande.details');

    Route::get('/panier', [PanierController::class, 'index'])->name('panier');
    Route::post('/panier/add/{menu}', [PanierController::class, 'add'])->name('panier.add');
    Route::delete('/panier/remove/{id}', [PanierController::class, 'remove'])->name('panier.remove');
    Route::delete('/panier/clear', [PanierController::class, 'clear'])->name('panier.clear');
});

Route::middleware(['auth', 'is_admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/users', [UserController::class, 'index'])->name('admin.users');
    Route::get('/admin/users/{id}/edit', [UserController::class, 'edit'])->name('admin.users.edit');
    Route::put('/admin/users/{id}', [UserController::class, 'update'])->name('admin.users.update');
    Route::delete('/admin/users/{id}', [UserController::class, 'destroy'])->name('admin.users.destroy');
});

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';
