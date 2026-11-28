<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Mail\WelcomeMail;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Database\Eloquent\Attributes\UseResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class UserController extends Controller
{
   public function register(Request $request)
   {

      $request->validate([
         'name'=>'required|string|max:255',
         'email'=>'required|string|email|max:255|unique:users,email,except,id',
         'password'=>'required|string|min:8|confirmed'
      ]);
       $user=User::create([
         'name'=>$request->name,
         'email'=>$request->email,
         'password'=>Hash::make($request->password) 
      ]);
      Mail::to($user->email)->send(new WelcomeMail($user));
      return response()->json([
      'message'=>'User Registered Successfully',
      'User'=>$user
         ],201);
      
   }
   public function login(Request $request)
   {
       $user=$request->validate([
         'email'=>'required|string|email',
         'password'=>'required|string'
      ]);
      if(!Auth::attempt($request->only('email','password')))
         return response()->json([
            'message'=>'invalid email or password']
            ,401
      );
      $user=User::where('email',$request->email)->firstOrFail();
      $token=$user->createToken('auth_Token')->plainTextToken;
      return response()->json([
         'message'=>'login successfully',
         'User'=>$user,
         'Token'=>$token,
         ],201 );
   }
   public function logout(Request $request)
   {
      $request->user()->currentAccessToken()->delete();
       return response()->json([
         'message'=>'logout successfully']);

   }


    public function getProfile($id){
       $user=Auth::user();
       if($user->id != $id)
          return response()->json(['message'=>'Unauthurized'],403);
          
       $profile=$user->profile;
       return response()->json($profile,200);
    }
    public function getUserTasks($id){
       $user=Auth::user()->id;
        if($user->id != $id)
          return response()->json(['message'=>'Unauthurized'],403);
         $tasks=$user->tasks;
       return response()->json($tasks,200);
    }
    public function GetUser(){
      $user_id=Auth::user()->id;
      $userData=User::with('profile')->findOrFail($user_id);
       return new UserResource($userData);
    }
    
}
