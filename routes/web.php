<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReviewController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

//Route::get('/', function () {
  // return view('welcome');
//});

Route::get('/',function(){
    return view('index');
});
Route::get('/about',function(){
    return view('about');
})->name('about');
Route::get("skill",function(){
    return view('skill');
})->name('skill');

Route::get('/service',function(){
    return view('service');
})->name('service');

//form ke liye
Route::get('/', [ReviewController::class, 'index']);
//Route::get('/review', [ReviewController::class, 'create']);
Route::post('/review', [ReviewController::class, 'store']);