<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\RegisterResource;
use App\Models\User;
use Firebase\JWT\JWT;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    function register(RegisterRequest $request): JsonResponse {
        $payload = $request->validated();

        if (User::firstWhere("email", $payload["email"])) {
            throw new HttpResponseException(response([
                "errors" => [
                    "email" => [
                        "email already registered"
                    ]
                ]
            ], 400));
        }

        $user = new User();
        $user->email = $payload["email"];
        $user->name = $payload["name"];
        $user->password = Hash::make($payload["password"]);
        $user->save();

        return (new RegisterResource($user))->response()->setStatusCode(201);
    }

    function login(LoginRequest $request) {
        $payload = $request->validated();

        $user = User::firstWhere('email', $payload["email"]);

        if (!$user) {
            throw new HttpResponseException(response([
                "errors" => [
                    "messages" => [
                        "user not found"
                    ]
                ]
            ], 404));
        }

        if (!Hash::check($payload["password"], $user->password)) {
            throw new HttpResponseException(response([
                "errors" => [
                    "password" => [
                        "password not match"
                    ]
                ]
            ], 400));
        }

        // ambil secret key jwt
        $secret =  env('JWT_SECRET');

        // buat payload jwt
        // isinya kd cuma harus user id, bisa kam modifikasi aja
        $payload = [
            "user_id" => $user->id,
            "exp" => time() + 3600,
            'iat' => time(),
            'iss' => 'TIM 1',
        ];

        // buat token jwt
        $token = JWT::encode($payload, $secret, "HS256");

        return response([
            "data" => [
                "name" => $user->name,
                "email" => $user->email,
                "token" => $token
            ]
        ], 200);
    }
}
