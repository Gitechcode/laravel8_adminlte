
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProductController;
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



});
