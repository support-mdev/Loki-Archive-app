<?php

// use Illuminate\Http\Request;
use App\Http\Controllers\ListingController;
use App\Http\Controllers\UserController;
//use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Route;
//use Illuminate\Support\Facades\Storage;


// All Listings
Route::get('/', [ListingController::class, 'index']);

//Modify Data Auth
Route::middleware('auth')->group(function () {
    Route::get('/listings/create', [ListingController::class, 'create']);
    Route::post('/listings', [ListingController::class, 'store']);
    Route::get('/listings/manage', [ListingController::class, 'manage']);
    Route::get('/listings/{listing}/edit', [ListingController::class, 'edit']);
    Route::put('/listings/{listing}', [ListingController::class, 'update']);
    Route::delete('/listings/{listing}', [ListingController::class, 'destroy']);
});

// Single Listings
Route::get('/listings/{listing}', [ListingController::class, 'show']);

//Show Register/Create Form
Route::get('/register', [UserController::class, 'create']);

//Create New User
Route::post('/users', [UserController::class, 'store'])->middleware('throttle:5,1');

//Log User Out
Route::post('/logout', [UserController::class, 'logout']);

//Show Login Form
Route::get('/login', [UserController::class, 'login'])->name('login');

//Login User
Route::post('/login', [UserController::class, 'authenticate'])->middleware('throttle:5,1'); 

