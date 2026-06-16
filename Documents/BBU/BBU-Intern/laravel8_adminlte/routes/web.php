<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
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


Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth']);

Route::group([

    'middlewareGroups'=>['web']

],function(){



    Route::get('/product/list', [ProductController::class, 'list'])->name("products.list");

    Route::get('/product/create', [ProductController::class, 'createForm'])->name('products.create');

    Route::post('/product/create', [ProductController::class, 'createFormInsert'])->name('products.createinsert');

    Route::get('/product/delete/{id}', [ProductController::class, 'delete'])->name('products.delete');

    Route::get('/product/update/{id}', [ProductController::class, 'editItemGet'])->name('products.update');

    Route::post('/product/update/{id}', [ProductController::class, 'update']);

    //category routes

//    Route::get('/category/list', [CategoryController::class, 'list'])->name('categories.list');

    Route::get('/category/create', [CategoryController::class, 'createForm'])->name('categories.create');

    Route::post('/category/create', [CategoryController::class, 'createFormInsert'])->name('categories.createinsert');

    Route::get('/category/update/{id}', [CategoryController::class, 'editItemGet'])->name('categories.update');

    Route::post('/category/update/{id}', [CategoryController::class, 'update'])->name('categories.updateinsert');

    Route::get('/category/delete/{id}', [CategoryController::class, 'delete'])->name('categories.delete');

    Route::get('/category', [CategoryController::class, 'index'])->name('categories.index');

    Route::post('/category/store', [CategoryController::class, 'store'])->name('categories.store');

    Route::get('/category/edit/{id}', [CategoryController::class, 'edit'])->name('categories.edit');

    Route::delete('/category/delete/{id}', [CategoryController::class, 'destroy'])->name('categories.destroy');



});
