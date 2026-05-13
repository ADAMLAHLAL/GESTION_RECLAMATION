<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\ReclamationController;
use App\Http\Controllers\TraitementController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\AdminController;

Auth::routes();

Route::get('/', function () {
    return redirect()->route('reclamations.index');
});

// Client
Route::middleware(['auth'])->group(function () {
    Route::resource('reclamations', ReclamationController::class);

    // Profil
    Route::get('profil', function () {
        return view('profil');
    })->name('profil');

    Route::patch('profil', function (Request $request) {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . auth()->id(),
        ]);
        auth()->user()->update($request->only(['name', 'email']));
        return back()->with('success', 'Profil mis à jour.');
    })->name('profil.update');
});

// Agent
Route::middleware(['auth'])->prefix('agent')->name('agent.')->group(function () {
    Route::get('dashboard', [TraitementController::class, 'dashboard'])->name('dashboard');
    Route::post('reclamations/{reclamation}/traiter', [TraitementController::class, 'store'])->name('traiter');
    Route::patch('reclamations/{reclamation}/statut', [TraitementController::class, 'updateStatut'])->name('statut');
});

// Admin
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('dashboard', [AdminController::class, 'index'])->name('dashboard');
    Route::resource('categories', CategorieController::class);
    Route::get('users', [AdminController::class, 'users'])->name('users');
    Route::patch('users/{user}/role', [AdminController::class, 'updateRole'])->name('users.role');
});