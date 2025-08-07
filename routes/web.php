<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;

Route::get('/login', function () {
    return view('login');
 });
Route::get('/logout', function (){
    session::forget('user');
    return redirect('/login');
});
//Route::view("/","login");
Route::post("/login",[UserController::class,'login'] );
Route::get("/",[ProductController::class,'index'] );
Route::get("detail/{id}",[ProductController::class,'detail'] );
Route::get("search",[ProductController::class,'search'] );
Route::post("add_to_cart",[ProductController::class,'addToCart'] );
Route::get("cartlist",[ProductController::class,'cartlist'] );
Route::get("removecart/{id}",[ProductController::class,'removecart'] );
Route::get("ordernow",[ProductController::class,'ordernow'] );
Route::POST("orderplace",[ProductController::class,'orderplace'] );
Route::get("myorder",[ProductController::class,'myorder'] );