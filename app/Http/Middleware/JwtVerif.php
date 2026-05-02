<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Exception;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class JwtVerif
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        // ambil token dari bearer token
        $token = $request->bearerToken();

        // cek apakah tokennya ada atau tidak
        if (!$token) {
            return response()->json([
                "errors" => "Unauthorized"
            ], 401);
        } else {
            try {
                // kalau token valid decrypt jwt nya
                $secret =  env('JWT_SECRET');
                $jwt = JWT::decode($token, new Key($secret, "HS256"));
                // cari user dari user id yang ada di jwt
                $user = User::firstWhere("id", $jwt->user_id);
                // autentikasi user
                Auth::login($user);
                // biarkan user melanjutkan request nya
                return $next($request);
            } catch (\Exception $e) {
                return response()->json([
                    "errors" => "samting wong"
                ], 401);
            }
        }
    }
}
