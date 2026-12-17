<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Foundation\Auth\User as AuthUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(RegisterRequest $request){
      $data=$request->validated();
      $user=User::create([
        'name'=>$data['name'],
        'email'=>$data['email'],
        'password'=>Hash::make($data['password'])]);
          $token =$user->createToken('auth_token')->plainTextToken;
          return response()->json(
            [
              'user'=>$user,
              'token'=>$token,
            ]
          );
    } 
    public function login(LoginRequest $request){
      $data=$request->validated();
      $user=User::where('email',$data['email'])->first();
      if(!$user ||!Hash::check($data['password'],$user->password)){
return response()->json(['message'=>'invalid email or password'],401);
      }
      $token=$user->createToken('auth_token')->plainTextToken;
      return response()->json(
            [
              'user'=>$user,
              'token'=>$token,
            ]);
    }
    public function logout(Request $request){
      $request->user()->currentAccessToken()->delete();
      return response()->json(['message'=>'logout successfully']);
    }
}
