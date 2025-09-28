<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;

class JWTMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if(!$request->hasHeader('Authorization')){
            return response()->json(['error' => 'token not provided'],401);
        }

        try{

            JWTAuth::parseToken()->authenticate();
        
        } catch(JWTException $e) {
            return response()->json(['error' => 'token not valid'],401);
        }
        return $next($request);
    }
}
