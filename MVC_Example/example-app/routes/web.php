<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ImmeubleController;
use App\Http\Controllers\AppartementController;
use App\Http\Controllers\MessageSndController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\LinkController;
use App\Http\Controllers\LawController;
use App\Http\Controllers\TerminologyController;
use App\Http\Controllers\PlaceController;
use App\Http\Controllers\RoomController;
Route::get('/', function () {
    return view('home');
});

Auth::routes(

);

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
    Route::get('/immeubles/{immeuble}/appartements/{appartement}', 
    [AppartementController::class, 'show'])->name('appartements.show');
    Route::post('/appartements/{appartement}/apply', [AppartementController::class, 'apply'])->name('appartements.apply');
    
    Route::get('/files', [FileController::class, 'mainIndex'])->name('files.index');
    Route::get('/files/search', [FileController::class, 'search'])->name('files.search');
    Route::get('/files/{category}', [FileController::class, 'index']);
    Route::get('/file/{id}', [FileController::class, 'viewFile'])->name('file.view');
    Route::get('/links', [LinkController::class, 'index'])->name('links.index');
    Route::get('/laws', [LawController::class, 'index'])->name('laws.index');
    Route::get('/law/{id}', [LawController::class, 'viewLaw'])->name('law.view');

    Route::get( '/terminology' , [TerminologyController::class, 'index'])->name('terminology.index');

    Route::get('/places', [PlaceController::class, 'index'])->name('places.index');
    Route::get('/places/create', [PlaceController::class, 'create'])->name('places.create');
    Route::post('/places', [PlaceController::class, 'store'])->name('places.store');
    Route::get('/places/{place}/edit', [PlaceController::class, 'edit'])->name('places.edit');
    Route::put('/places/{place}', [PlaceController::class, 'update'])->name('places.update');
    Route::delete('/places/{place}', [PlaceController::class, 'destroy'])->name('places.destroy');
    Route::get('/places/{place}', [PlaceController::class, 'show'])->name('places.show');

    Route::get('/rooms', [RoomController::class, 'index'])->name('rooms.index');