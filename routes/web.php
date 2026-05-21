<?php

use App\Http\Controllers\RegisterController;
use App\Http\Controllers\SesionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('sesion.login');
});



Route::get('/register/create',[RegisterController::class,'create'])->name('register.create');
Route::post('/register/store',[RegisterController::class,'store'])->name('register.store');


Route::get('/sesion/create',[SesionController::class,'create'])->name('sesion.create');
Route::post('/sesion/store',[SesionController::class,'store'])->name('sesion.store');



Route::middleware('auth')->group(function () {


    Route::get('/usuarios/home',[UserController::class,'showPhothos'])->name('usuarios.home');


    Route::get('/usuario/publicacion',[UserController::class,'create'])->name('usuarios.create');

    
    Route::post('/usuarios/store',[UserController::class,'store'])->name('usuarios.store');

  
    Route::get('/photos/{photo}/edit', [UserController::class, 'edit'])->name('photos.edit');


    Route::put('/photos/{photo}', [UserController::class, 'update'])->name('photos.update');

 
    Route::delete('/usuario/borrar/{photo}',[UserController::class,'borrar'])->name('usuarios.borrar');
});