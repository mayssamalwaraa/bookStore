<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthorsController;
use App\Http\Controllers\BooksController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\GallaryController;
use App\Http\Controllers\PublishersController;
use App\Http\Controllers\UsersController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/',[GallaryController::class,'index'])->name('gallary.index');
});
// Route::get('/',[GallaryController::class,'index'])->name('gallary.index');
Route::get('/search',[GallaryController::class,'search'])->name('search');
Route::get('/book/{book}',[BooksController::class,'details'])->name('book.details');
Route::post('/book/{book}/rate',[BooksController::class,'rate'])->name('book.rate');


Route::get('/categories',[CategoriesController::class,'list'])->name('galary.categories.index');
Route::get('/categories/search',[CategoriesController::class,'search'])->name('galary.categories.search');
Route::get('/categories/{category}',[CategoriesController::class,'result'])->name('galary.categories.show');

Route::get('/publisheres',[PublishersController::class,'list'])->name('galary.publisheres.index');
Route::get('/publisheres/search',[PublishersController::class,'search'])->name('galary.publisheres.search');
Route::get('/publisheres/{publisher}',[PublishersController::class,'result'])->name('galary.publisheres.show');

Route::get('/authores',[AuthorsController::class,'list'])->name('galary.authores.index');
Route::get('/authores/search',[AuthorsController::class,'search'])->name('galary.authores.search');
Route::get('/authores/{author}',[AuthorsController::class,'result'])->name('galary.authores.show');

Route::prefix('/admin')->middleware('can:update-books')->group(function(){
Route::get('',[AdminController::class,'index'])->name('admin.index');
Route::resource('/books',BooksController::class);
Route::resource('/categories',CategoriesController::class);
Route::resource('/publishers',PublishersController::class);
Route::resource('/authors',AuthorsController::class);
Route::resource('/users',UsersController::class)->middleware('can:update-users');

});
Route::post('/cart',[CartController::class,'addToCart'])->name('cart.add')->middleware('auth');
Route::get('/cart',[CartController::class,'viewCart'])->name('cart.view')->middleware('auth');
Route::post('/removeOne/{book}',[CartController::class,'removeOne'])->name('cart.remove_one');
Route::post('/removeAll',[CartController::class,'removeAll'])->name('cart.remove_all');













