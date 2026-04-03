<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\RegisterController;
use App\Http\Controllers\userController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\FavouriteController;
use App\Http\Controllers\ReactionsController;
use App\Http\Controllers\StoryController;

Route::controller(RegisterController::class)->group(function(){
    Route::post('register', 'register');
    Route::post('login', 'login');
    });

        Route::middleware('auth:sanctum')->group(function(){
            Route::post('logout',[RegisterController::class,'logout']);

            Route::get('indexProfile',[userController::class,'index']);
            Route::get('profile',[userController::class,'show']);
            Route::post('updateProfile',[userController::class,'update']);
            Route::delete('deleteProfile',[userController::class,'destroy']);

            Route::post('createChat',[ChatController::class,'storeChat']);
            Route::get('indexChat',[ChatController::class,'indexChat']);
            Route::delete('deleteChat',[ChatController::class,'deleteChat']);
            Route::get('searchChat',[ChatController::class,'searchChat']);
            Route::post('leaveChat',[ChatController::class,'leaveChat']);
            Route::put('updateChat',[ChatController::class,'updateChat']);

            Route::post('sendMessage',[MessageController::class,'sendMessage']);
            Route::get('indexMessage',[MessageController::class,'getMessage']);
            Route::delete('deleteMessage',[MessageController::class,'deleteMessage']);
            Route::put('updateMessage',[MessageController::class,'updateMessage']);
            Route::get('searchMessage',[MessageController::class,'searchMessage']);

            Route::post('addStory',[StoryController::class,'addStory']);
            Route::get('indexStories',[StoryController::class,'getStory']);
            Route::put('hideStory',[StoryController::class,'hideStory']);

            Route::post('addFav',[FavouriteController::class,'addFav']);
            Route::get('indexFav',[FavouriteController::class,'indexFav']);

            Route::post('addRec',[ReactionsController::class,'addRec']);
        });

    



Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
