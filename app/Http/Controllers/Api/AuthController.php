<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Http\Requests\Api\UserRequest;
use Auth;

class AuthController extends Controller
{



  public function register(UserRequest $request){
    
    return $request;
  }





    public function login(Request $request){

       if( Auth::attempt(['email'=>$request->email , 'password'=>$request->password]))
       {
        $user=Auth::user();
        $token = $user->createToken('token-name');

         return response()->json(['token'=>$token->plainTextToken , 'User'=>$user]);

       }else{
        return response()->json(['message'=>'something wrong try again']);
       }

    }
    public function logout(Request $request){
      $request->user()->currentAccessToken()->delete();
     return response()->json(['message'=>'Logout Success']);

    }
}
