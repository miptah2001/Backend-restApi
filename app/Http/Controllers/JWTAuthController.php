<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;

class JWTAuthController extends Controller
{
    //handling register
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(),[
          'nama' => 'required|string|max:255',
          'email' => 'required|string|email|max:255',
          'password' => 'required|string|min:6', 
        ]);

        if($validator->fails()){
            return response()->json($validator->errors()->toJson(),400);
        }
        //jika validasi ok
        $user = User::create([
         'nama' =>$request->get('nama'),
         'email' =>$request->get('email'),
         'password' => Hash::make($request->get('password')),  
        ]); 

        $token = JWTAuth::fromUser($user);

        return response()->json(compact('user', 'token'),201);
    }
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'passwoed');

        $token = JWTAuth::attempt($credentials);

        if(!$token){
            return response()->json(['error' => 'invalid credentials'], 401);
        }
        return response()->json(compact('token'));
    }
}
