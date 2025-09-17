<?php
use App\Http\Controllers\ImageController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('index');

Route::get('registro', [ImageController::class, 'show'])->name('register');
Route::post('hacer-registro', [ImageController::class, 'create'])->name('GuardarenDB');
Route::post('validar/us', [ImageController::class, ('VALIDAR')])->name('acceso');
