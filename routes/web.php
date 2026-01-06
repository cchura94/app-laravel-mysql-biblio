<?php

use App\Http\Controllers\LibroController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    // return view('welcome');
    return redirect("/libro");
});

Route::middleware('auth')->group(function(){
    Route::get("/libro/{id_libro}/prestar", [LibroController::class, "funPrestarLibro"]);
    Route::post("/libro/{id_libro}/prestar", [LibroController::class, "funPrestarLibroBD"]);
    
    Route::resource("/libro", LibroController::class);

});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
