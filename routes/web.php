<?php

use App\Http\Controllers\ClapController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CommentController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/@{user:username}', [PublicProfileController::class, 'show'])
    ->name('profile.show');

Route::middleware(['auth', 'verified'])->group(function (){
    Route::get('/', [PostController::class, 'index'])
        ->name('dashboard');

    Route::get('/myPost', [PostController::class, 'myPost'])
        ->name('post.myPost');

    Route::get('/category/{category}', [PostController::class, 'category'])
        ->name('post.byCategory');

    Route::get('/post/create', [PostController::class, 'create'])
        ->name('post.create');
 
    Route::post('/post/create', [PostController::class, 'store'])
        ->name('post.store');

    Route::get('/post/{post:slug}/edit', [PostController::class, 'edit'])
        ->name('post.edit');

    Route::put('/post/{post:slug}', [PostController::class, 'update'])
        ->name('post.update');

    Route::delete('/post/{post}', [PostController::class, 'destroy'])
        ->name('post.destroy');

    Route::get('/@{username}/{post:slug}', [PostController::class, 'show'])
        ->name('post.show');

    Route::post('/posts/{post}/comments', [CommentController::class, 'store'])
        ->name('comments.store');

    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])
        ->name('comments.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
