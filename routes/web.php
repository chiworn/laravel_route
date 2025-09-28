<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\ValidateController;
use App\Models\Product;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });
// Route::get('/index',[ValidateController::class,'index'])->name('index');
// Route::get('/crud',[ValidateController::class,'index']);
// Route::post('/store',[ValidateController::class,'store'])->name('store');
// Route::get('find/{id}',[ValidateController::class,'finduser'])->name('finduser');
// Route::put('/update/{id}',[ValidateController::class,'update'])->name('update');
// Route::delete('/delete/{id}',[ValidateController::class,'destroy'])->name('delete');    

Route::get('/',[ProductController::class ,'index'])->name('index');
Route::post('/',[ProductController::class,'store'])->name('create');
Route::put('/{id}',[ProductController::class, 'update'])->name('update');
Route::delete('/{id}',[ProductController::class,'destroy'])->name('destory');