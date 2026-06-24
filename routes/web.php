<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\AuthController;

Route::get('/', [PagesController::class, 'home']);
//Route::get('/cat{id}', [PagesController::class, 'find_category']);


Route::post('/side-posts', [PostController::class, 'add_side_post']);
Route::get('/side', [PagesController::class, 'show_side_posts']);

//add image
Route::post('/upload-img', [PostController::class, 'add_image']);

//blog page
Route::get('/blogs/{id}', [PagesController::class, 'show_blogs']);
// Route::get('/find-blogs/{id}', [PagesController::class, 'find_blogs']);

Route::get('/category/{id}', [CategoryController::class, 'category']);
Route::get('/find{id}', [CategoryController::class, 'find_category']);






// Route::get('/register', [AuthController::class, 'show_register']);
// Route::post('/register', [AuthController::class, 'handle_register']);

Route::get('/login', [AuthController::class, 'show_login'])->name('login');
Route::post('/login', [AuthController::class, 'handle_login']);

Route::middleware('auth')->group(function () {
Route::get('/add', [PagesController::class, 'cat']);
Route::post('/add', [CategoryController::class, 'add_cat']);

Route::get('/posts', [PagesController::class, 'post']);
Route::post('/posts', [PostController::class, 'add_post']);
Route::get('/postes', [PagesController::class, 'show_posts']);

Route::get('/admin', [AuthController::class, 'admin']);

//edit
Route::get('/edit/{id}', [PagesController::class, 'show_edit']);
Route::post('/edit/{id}', [PostController::class, 'save_edit']);

//Articles
Route::get('/art', [PagesController::class, 'show_articles']);

//delete
Route::get('/delete/{id}', [PagesController::class, 'deleteBlog']);

//logOut
Route::get('/logout', [AuthController::class, 'logout']);
});
