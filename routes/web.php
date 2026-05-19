<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PensilController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::middleware(['auth'])->group(function () {

    Route::get('/home', [HomeController::class, 'index'])->name('home');

    /* PROFILE */
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');

    /* BUKU */
    Route::get('/buku', [BukuController::class, 'index'])->name('buku.index');

    // admin only 
    Route::middleware(['cekrole:admin'])->group(function () {
        Route::get('/buku/create', [BukuController::class, 'create'])->name('buku.create');
        Route::post('/buku', [BukuController::class, 'store'])->name('buku.store');
        Route::get('/buku/{buku}/edit', [BukuController::class, 'edit'])->name('buku.edit');
        Route::put('/buku/{buku}', [BukuController::class, 'update'])->name('buku.update');
        Route::delete('/buku/{buku}', [BukuController::class, 'destroy'])->name('buku.destroy');
    });

    Route::get('/buku/{buku}', [BukuController::class, 'show'])->name('buku.show');

    /* PENSIL */
    Route::get('/pensil', [PensilController::class, 'index'])->name('pensil.index');

    // admin + petugas
    Route::middleware(['cekrole:admin,petugas'])->group(function () {
        Route::get('/pensil/create', [PensilController::class, 'create'])->name('pensil.create');
        Route::post('/pensil', [PensilController::class, 'store'])->name('pensil.store');
        Route::get('/pensil/{pensil}/edit', [PensilController::class, 'edit'])->name('pensil.edit');
        Route::put('/pensil/{pensil}', [PensilController::class, 'update'])->name('pensil.update');
        Route::delete('/pensil/{pensil}', [PensilController::class, 'destroy'])->name('pensil.destroy');
    });

    Route::get('/pensil/{pensil}', [PensilController::class, 'show'])->name('pensil.show');

    /* USER (ADMIN ONLY) */
    Route::middleware(['cekrole:admin'])->group(function () {
        Route::get('/user', [UserController::class, 'index'])->name('user.index');
        Route::get('/user/{user}/edit', [UserController::class, 'edit'])->name('user.edit');
        Route::put('/user/{user}', [UserController::class, 'update'])->name('user.update');
        Route::delete('/user/{user}', [UserController::class, 'destroy'])->name('user.destroy');
    });

});