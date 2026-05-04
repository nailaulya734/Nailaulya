<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\V1\PostsController;
use App\Http\Controllers\V1\AUTH\AuthController;
use App\Http\Controllers\CommentController;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });

Route::get('/', function () {
    return 'Hello World';
});

Route::group(['namespace' => 'App\Http\Controllers', 'prefix' => 'v1'], function () {

    Route::group(['prefix' => 'auth', 'middleware' => 'throttle:5,1'], function () {
        Route::post('/login', [AuthController::class, 'login']);
        Route::post('/register', [AuthController::class, 'register']);
        Route::get('/me', [AuthController::class, 'me'])->middleware('auth:api');
        Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:api');
    });


    Route::group([
        'middleware' => ['auth:api', 'throttle:5,1']
    ], function () {

        Route::group(['prefix' => 'posts'], function () {
            Route::get('/', [PostsController::class, 'index']);
            Route::get('/{id}', [PostsController::class, 'show']);

            Route::group(['middleware' => 'checkrole:admin'], function () {
                Route::post('/', [PostsController::class, 'createdPost']);
                Route::put('/{id}', [PostsController::class, 'updatePost']);
                Route::delete('/{id}', [PostsController::class, 'deletePost']);
            });
        });

            /// Comment Routes
        Route::get('/posts/{id}/comments', [CommentController::class, 'index']);
        Route::get('/comments/{id}', [CommentController::class, 'show']);

        Route::group(['middleware' => 'checkrole:admin'], function () {
            Route::post('/posts/{id}/comments', [CommentController::class, 'store']);
            Route::put('/comments/{id}', [CommentController::class, 'update']);
            Route::delete('/comments/{id}', [CommentController::class, 'destroy']);
        });
    });

});
