<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\FavoriteController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES (NO LOGIN REQUIRED)
|--------------------------------------------------------------------------
*/

// User Auth
Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);

Route::get('/logout', [AuthController::class, 'logout']);


// Admin Auth
Route::get('/admin/admin-login', [AdminAuthController::class, 'showLogin']);
Route::post('/admin/admin-login', [AdminAuthController::class, 'login']);

Route::get('/admin/admin-register', [AdminAuthController::class, 'showRegister']);
Route::post('/admin/admin-register', [AdminAuthController::class, 'register']);

Route::get('/admin/logout', [AdminAuthController::class, 'logout']);


/*
|--------------------------------------------------------------------------
| USER PROTECTED ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/', [BookController::class, 'home']);

Route::middleware(['userAuth'])->group(function () {

    

    Route::get('/categories', [CategoryController::class, 'userCategories']);
    

    Route::get('/books', [BookController::class, 'index']);
    Route::get('/book/{id}', [BookController::class, 'show']);
    Route::get('/books/category/{id}', [BookController::class, 'categoryBooks']);
    Route::get('/search', [BookController::class, 'search']);
    Route::get('/api-read/{id}', [BookController::class, 'apiRead']);
    Route::post('/favorite/add/{id}', [FavoriteController::class, 'add']);

Route::get('/favorites', [FavoriteController::class, 'index']);

Route::get('/favorite/remove/{id}', [FavoriteController::class, 'remove']);
Route::post('/favorite/api', [FavoriteController::class, 'addApi']);
});


/*
|--------------------------------------------------------------------------
| ADMIN PROTECTED ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['adminAuth'])->group(function () {

    // Dashboard
    Route::get('/admin/admin-home', [BookController::class, 'adminHome']);

    // Books
    Route::get('/admin/add-book', [BookController::class, 'create']);
    Route::post('/admin/add-book', [BookController::class, 'store']);
    Route::delete('/admin/delete-book/{id}', [BookController::class, 'destroy']);

    // Users
    Route::get('/admin/users', [UserController::class, 'index']);
    Route::get('/admin/users/edit/{id}', [UserController::class, 'edit']);
    Route::post('/admin/users/update/{id}', [UserController::class, 'update']);
    Route::delete('/admin/users/delete/{id}', [UserController::class, 'destroy']);

    // Categories
    Route::get('/admin/category', [CategoryController::class, 'index']);
    Route::post('/admin/category', [CategoryController::class, 'store']);
    Route::get('/admin/category/edit/{id}', [CategoryController::class, 'edit']);
    Route::post('/admin/category/update/{id}', [CategoryController::class, 'update']);
    Route::delete('/admin/category/delete/{id}', [CategoryController::class, 'destroy']);
    Route::get('/admin/edit-book/{id}', [BookController::class, 'edit']);
Route::post('/admin/update-book/{id}', [BookController::class, 'update']);
});