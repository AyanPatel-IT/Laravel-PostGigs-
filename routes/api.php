<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PostController;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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

// Common Resource Routes:
// index - Show ALL listings
// show - Show SINGLE listing
// create - Show form to CREATE new listing
// store - STORE new listing
// edit - Show form to edit listing
// update - UPDATE listing
// destroy - DELETE listing 




Route::get('/post',function(){
    return response()->json([
        'posts' => [
            'id'=>1,
            'name'=>'Ayan'
        ]
    ]);
});

// // Route::apiResource('posts',PostController::class);
// Route::get('posts',[PostController::class,'index'])->middleware('role:admin,editor,viewer');
// Route::get('posts/{id}',[PostController::class,'show'])->middleware('role:admin,editor,viewer');


// Route::put('update/{id}',[PostController::class,'update'])->middleware('role:admin,editor');
// Route::delete('delete/{id}',[PostController::class,'destroy'])->middleware('role:admin,editor');

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });

Route::post('/login', [AuthController::class, 'login']);

// View only - all roles
Route::middleware(['auth:sanctum', 'role.check'])->group(function () {
    Route::get('posts', [PostController::class, 'index']);
    Route::get('posts/{id}', [PostController::class, 'show']);
});

// Create & Delete - admin only
Route::middleware(['auth:sanctum', 'role.check'])->group(function () {
    Route::post('posts', [PostController::class, 'store']);
    Route::delete('posts/{id}', [PostController::class, 'destroy']);
});

// Edit - admin and editor
Route::middleware(['auth:sanctum', 'role.check'])->group(function () {
    Route::put('posts/{id}', [PostController::class, 'update']);
});

//  "title": "My third Post",
//   "description": "This is the content"