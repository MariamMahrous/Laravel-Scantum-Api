<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


Route::post('register',[AuthController::class,'register']);
Route::post('login',[AuthController::class,'login']);



Route::group(['middleware'=>['auth:sanctum']],function(){
    Route::group(['prefix'=>'products'],function(){
        Route::post('store', [ProductController::class, 'store']);
        Route::post('update/{id}', [ProductController::class, 'update']);
        Route::post('delete/{id}', [ProductController::class, 'destroy']);
         });
  Route::post('logout',[AuthController::class,'logout']);
    });
   
Route::group(['prefix'=>'products'],function(){
        Route::get('/', [ProductController::class, 'index']);
        Route::get('show/{id}', [ProductController::class, 'show']);
         Route::post('search/{name}', [ProductController::class, 'search']);
    });