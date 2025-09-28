<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostsController;
use App\Http\Controllers\CommentsController;
use App\Http\Controllers\JWTAuthController;
use App\Http\Controllers\LikesController;
use App\Http\Controllers\MessagesController;
use App\Http\Middleware\JWTMiddleware;

//menghandle auth
Route::post('register',[JWTAuthController::class, 'register']);
Route::post('login',[JWTAuthController::class, 'login']);
//menghandle posts
Route::prefix('v1')->group(function(){
    Route::middleware(JWTMiddleware::class)->prefix('posts')->group(function(){
        Route::get('/',[PostsController::class, 'index']);// mengambil semua data
        Route::post('/', [PostsController::class, 'store']);//menyimpan data
        Route::get('{id}', [PostsController::class, 'show']);//menampilkan data
        Route::put('{id}', [PostsController::class, 'update']); //merubah data
        Route::delete('{id}', [PostsController::class, 'destroy']);
    });
    //comment
    Route::middleware(JWTMiddleware::class)->prefix('comments')->group(function(){
        Route::post('/', [CommentsController::class, 'store']); //simpan data
        Route::delete('{id}', [CommentsController::class, 'destroy']); //hapus komentar
     });
     //likes
     Route::middleware(JWTMiddleware::class)->prefix('likes')->group(function(){
        Route::post('/', [LikesController::class, 'store']); //simpan data
        Route::delete('{id}', [LikesController::class, 'destroy']); //hapus like
     });

     //messages
     Route::middleware(JWTMiddleware::class)->prefix('messages')->group(function(){
        Route::post('/',[MessagesController::class, 'store']);//menyimpan
        Route::get('{id}',[MessagesController::class, 'show']);//lihat detail
   Route::get('/messages/{user_id}', [MessagesController::class, 'getMessages']);//lihat pesan masuk beerdasarkan user id
        Route::delete('{id}',[MessagesController::class, 'destroy']);
     });
});