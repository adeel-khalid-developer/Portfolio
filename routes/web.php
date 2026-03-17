<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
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

Route::get('/', function () {
    return view('welcome');
});


Route::get('/', function () {
    return view('index');
})->name('home');

use App\Http\Controllers\AuthController;

/* Guest user (login/register wale) */
Route::middleware('guest')->group(function () {

    Route::get('/login', function () {
        return view('login');
    });

    Route::post('/login',[AuthController::class,'login']);

    Route::get('/register', function () {
        return view('register');
    });

    Route::post('/register',[AuthController::class,'register']);

});

/* Login ke baad wale pages */
Route::middleware('auth')->group(function () {

    Route::get('/main', function () {
        return view('main');
    });

    Route::get('/logout',[AuthController::class,'logout']);

});