<?php

use App\Http\Controllers\BackendController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\QueriesController;
use App\Http\Middleware\CheckValueInHeader;
use App\Http\Middleware\LogRequest;
use App\Http\Middleware\UpperCaseName;
use Illuminate\Support\Facades\Route;

Route::get("/test", function(){
    return "el backend de la mera polla";
});


Route::get("/backend/{id?}", [BackendController::class, "get"]);
Route::get("/backend", [BackendController::class, "getAll"]);
Route::post("/backend", [BackendController::class, "create"]);
Route::get("/query", [QueriesController::class, "get"]);
Route::get("/query/{id}", [QueriesController::class, "getById"]);
Route::get("/query/method/names", [QueriesController::class, "getNames"]);
Route::get("/query/method/search/{name}/{price}", [QueriesController::class, "searchByName"]);
Route::post("/query/method/advanced-search", [QueriesController::class, "advancedSearch"]);
Route::get("/query/method/join", [QueriesController::class, "join"]);
Route::get("/query/method/group", [QueriesController::class, "groupBy"]);
Route::apiResource("/products", ProductController::class)
    ->middleware(LogRequest::class)
    ->middleware(UpperCaseName::class)
    ->middleware(CheckValueInHeader::class);


