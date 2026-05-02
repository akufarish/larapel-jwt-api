<?php

use App\Http\Controllers\AuthController;
use App\Http\Middleware\JwtVerif;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware(JwtVerif::class);

Route::prefix("/auth")->group(function () {
    Route::post("/register", [AuthController::class, "register"]);
    Route::post("/login", [AuthController::class, "login"]);
});

// ini route wajib token

Route::get("/guarded", function () {
    return response([
        "data" => [
            "message" => "cuma bisa diakses kalau ada token"
        ]
    ], 200);
})->middleware(JwtVerif::class);