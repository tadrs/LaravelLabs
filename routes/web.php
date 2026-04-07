<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('posts', PostController::class);

Route::post('/posts/{id}/comments', [PostController::class, 'storeComment']);
Route::delete('/comments/{id}', [PostController::class, 'destroyComment']);