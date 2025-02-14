<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ImmeubleController;

Route::get('/', function () {
    return view('home');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

//Immeubles, general user can see

Route::get('/immeubles', [ImmeubleController::class, 'index'])->name('immeubles.index'); 

//Admin can create, edit, delete immeubles
    Route::get('/immeubles/create', [ImmeubleController::class, 'create'])->name('immeubles.create');
    Route::get('/immeubles/{immeuble}/edit', [ImmeubleController::class, 'edit'])->name('immeubles.edit');
    Route::post('/immeubles', [ImmeubleController::class, 'store'])->name('immeubles.store');
    Route::put('/immeubles/{immeuble}', [ImmeubleController::class, 'update'])->name('immeubles.update');
    Route::delete('/immeubles/{immeuble}', [ImmeubleController::class, 'destroy'])->name('immeubles.destroy');



 Route::get('/immeubles/{immeuble}', [ImmeubleController::class, 'show'])->name('immeubles.show');
