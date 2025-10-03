<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Auth;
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

Route::get('/', function () {
    return redirect('home');
    // return view('welcome');
});


Route::middleware('auth')->group(function () {
    Route::view('/home', 'home', [
        "data" => ProductController::all_products(),
        "categories" => CategoryController::all_categories(),  
    ])->name('home');

    Route::prefix('products')->controller(ProductController::class)->group(function(){
        Route::post('/', 'store')->name('products.store');
        Route::get('/', 'all_products')->name('products.all_products');
        Route::put('/', 'update')->name('products.update');
        Route::get('/{id}', 'delete')->name('products.delete');
    });
    
    Route::prefix('categories')->controller(CategoryController::class)->group(function(){
        Route::post('/', 'store')->name('categories.store');
        Route::get('/', 'all_categories')->name('categories.all_categories');
        Route::put('/', 'update')->name('categories.update');
        Route::get('/{id}', 'delete')->name('categories.delete');
    });
    });


Route::prefix('users')->group(function(){
    Route::get('/', function() {
        return Auth::id();
    })->name('users.all_users');

    // Route::get('/login', function(){
    //     return view('auth.login');
    // })->name('auth.login');
    Route::view('/login', 'auth.login')->name('auth.login');

    Route::post('/login', [AuthController::class, 'login'])->name('auth.login.post');

    // Route::get('/register', function(){
    //     return view('auth.register');
    // })->name('auth.register');
    Route::view('/register', 'auth.register')->name('auth.register');

    Route::post('/register', [AuthController::class, 'register'])->name('auth.register.post');
});