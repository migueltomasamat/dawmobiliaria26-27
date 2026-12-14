<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InmuebleController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::get('/id',function (Request $request) {
    return response(json_encode([
        "message"=>"Quieres ver la id"
    ]));
});
Route::get('/inmuebles',[InmuebleController::class,'index']);
