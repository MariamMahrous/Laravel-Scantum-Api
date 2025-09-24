<?php

namespace App\Http\Controllers\Api;

use Auth;
use App\Models\User;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\UserRequest;
use App\Http\Requests\Api\LoginRequest;





class AuthController extends Controller
{



  public function register(UserRequest $request){
    
   try{

    $user=User::create([
      'name'=>$request->name,
      'email'=>$request->email,
      'password'=>bcrypt($request->password)
    ]);
    $token =$user->createToken('userToken')->plainTextToken;
    return response()->json([
    'message'=> 'Saved Successfully',
    'User'=>$user,
    'Token'=>$token

    ],201);


   }catch(\Exception $e){
    return response()->json([
    'message'=>"An error occurred while Store  User",
    'error'=>$e->getMessage()
    ],500);
    
   }
  }





    public function login(LoginRequest $request){
try{
       if( Auth::attempt(['email'=>$request->email , 'password'=>$request->password]))
       {
        $user=Auth::user();
        $token =$user->createToken('userToken')->plainTextToken;

       return response()->json([
         'User'=>$user,
         'Token'=>$token

           ],200);
          }else {
            
            return response()->json([
                'message' => 'البريد الإلكتروني أو كلمة المرور غير صحيحة.'
            ], 401);
        }
       }catch(\Exception $e){
    return response()->json([
    'message'=>"An error occurred while Login  User",
    'error'=>$e->getMessage()
    ],500);

    }}

    public function logout(){
         try{
        auth()->user()->tokens()->delete();
     return response()->json(['message'=>'Logout Success'],200);
             }catch(\Exception $e){
     
                return response()->json([
         'message'=>"An error occurred while Logout  User",
         'error'=>$e->getMessage()
           ],500);
             }
     }
}
