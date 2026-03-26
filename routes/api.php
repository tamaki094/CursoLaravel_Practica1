<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BackendController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\QueriesController;
use App\Http\Middleware\CheckValueInHeader;
use App\Http\Middleware\LogRequest;
use App\Http\Middleware\UpperCaseName;
use Illuminate\Http\Request;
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
    ->middleware("jwt.auth", LogRequest::class);
    // ->middleware(LogRequest::class)  // Comentado temporalmente para debugging
    // ->middleware(UpperCaseName::class)
    // ->middleware(CheckValueInHeader::class);

Route::post("/register", [AuthController::class, "register"]);
Route::post("/login", [AuthController::class, "login"])->name("login");

// // Ruta de prueba para verificar JWT
// Route::get("/test-jwt", function(Request $request) {
//     return response()->json([
//         'message' => 'Token válido',
//         'user' => auth('api')->user(),
//         'headers' => $request->headers->all(),
//         'token_from_header' => $request->header('Authorization')
//     ]);
// })->middleware('jwt.auth');

// // Ruta para debuggear el token sin middleware
// Route::post("/debug-token", function(Request $request) {
//     $authHeader = $request->header('Authorization');

//     return response()->json([
//         'auth_header_received' => $authHeader,
//         'all_headers' => $request->headers->all(),
//         'method' => $request->method(),
//         'url' => $request->fullUrl()
//     ]);
// });

// Ruta para probar login básico
Route::post("/test-login", function(Request $request) {
    $credentials = $request->only(['email', 'password']);

    try {
        if (!$token = \Tymon\JWTAuth\Facades\JWTAuth::attempt($credentials)) {
            return response()->json(['error' => 'Credenciales inválidas'], 401);
        }

        return response()->json([
            'success' => true,
            'access_token' => $token,
            'token_type' => 'bearer'
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'error' => 'Error al generar token',
            'exception' => $e->getMessage()
        ], 500);
    }
});




