<?php

use App\Http\Controllers\ListingController;
use App\Http\Controllers\UserController;
use App\Models\Listing;
use App\Models\ListingModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/hello', function () {
//     return response('<h1>Hello world</h1>', 200)
//         ->header('Content-Type', 'text/plain');
// });
// //{id}->wildcard
// Route::get('/post/{id}', function ($id) {
//     // //dd->die and dump
//     // dd($id);
//     //  //dd->Dump, Die, Debug
//     // ddd($id);
//     return response('Post ' . $id);
// })->where('id', '[0-9]+');

// Route::get('/search',function(Request $request){
//     return('<b>Name:</b>'.$request->name.' <b>City:</b>'.$request->city);
// });



// Common Resource Routes:
// index - Show all listings
// show - Show single listing
// create - Show form to create new listing
// store - Store new listing
// edit - Show form to edit listing
// update - Update listing
// destroy - Delete listing  


//Homepage->Listing
Route::get('/',action: [ListingController::class,'index']);


//Create Listing
Route::get('/listing/create',[ListingController::class,'create'])->middleware('auth');

//Store Listing Data
Route::post('/listing',[ListingController::class,'store'])->middleware('auth');


Route::get('/listing/{listing}/edit',[ListingController::class,'edit'])->middleware('auth');


Route::put('/listing/{listing}',[ListingController::class,'update'])->middleware('auth');

Route::delete('/listing/{listing}',[ListingController::class,'destroy'])->middleware('auth');

//Manage Listing
Route::get('/listing/manage',[ListingController::class,'manage'])->middleware('auth');


//Single List
Route::get('/listing/{listing}',[ListingController::class,'show']);

//Create and store User
Route::get('/register',[UserController::class,'create'])->middleware('guest');
Route::post('/users',[UserController::class,'store']);

//Show Login form
Route::get('/login',[UserController::class,'login'])->name('login')->middleware('guest');

//Login User
Route::post('/users/auth',[UserController::class,'auth']);

//Logout
Route::post('/logout',[UserController::class,'logout'])->middleware('auth');
