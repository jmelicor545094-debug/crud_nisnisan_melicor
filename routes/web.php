<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\controllerbooks;

Route::get('/', function () {
    return redirect('/books');
});

Route::get('/books', [controllerbooks::class,'index']);
Route::post('/books_saved', [controllerbooks::class,'store']);
Route::get('/books/{id}/edit',[controllerbooks::class,'edit']);
Route::put('/books/{id}',[controllerbooks::class,'update']);
Route::delete('/books/{id}',[controllerbooks::class,'destroy']);