<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ImmeubleController;
use App\Http\Controllers\AppartementController;
use App\Http\Controllers\MessageSndController;

Route::get('/', function () {
    return view('home');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');


Route::post('/contact/submit', [MessageSndController::class, 'submit'])->name('contact.submit');
//Immeubles, general user can see

Route::get('/immeubles', [ImmeubleController::class, 'index'])->name('immeubles.index'); 


//Admin can create, edit, delete immeubles
    Route::get('/immeubles/create', [ImmeubleController::class, 'create'])->name('immeubles.create');
    Route::get('/immeubles/{immeuble}/edit', [ImmeubleController::class, 'edit'])->name('immeubles.edit');
    Route::post('/immeubles', [ImmeubleController::class, 'store'])->name('immeubles.store');
    Route::put('/immeubles/{immeuble}', [ImmeubleController::class, 'update'])->name('immeubles.update');
    Route::delete('/immeubles/{immeuble}', [ImmeubleController::class, 'destroy'])->name('immeubles.destroy');


    Route::get('/immeubles/{immeuble}/appartements', [AppartementController::class,'index'])->name('immeubles.appartements.index');
    Route::get('/immeubles/{immeuble}', [ImmeubleController::class, 'show'])->name('immeubles.show');
    Route::get('/appartements/create', [AppartementController::class, 'create'])->name('appartements.create');
    Route::post('/appartements', [AppartementController::class, 'store'])->name('appartements.store');

