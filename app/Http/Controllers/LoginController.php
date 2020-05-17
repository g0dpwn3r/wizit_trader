<?php

namespace App\Http\Controllers;

use App\User;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;


class LoginController extends Controller
{
  public function login(Request $request) {
    if($request->filled(['login_email', 'login_password'])) {
      $request->validate([
     'login_email'    => 'required|string|email',
     'login_password' => 'required|string'
      ]);
      $response = $request->all();
      $user = User::where('email', $response['login_email'])->first();
      if($response['login_email'] == $user->email)  {
        if(password_verify($response['login_password'], $user->password)) {
          //add coockie here
          
          return response()->json(['data' => 'success']);
        } else {
          return response()->json(['data' => false]);
        }
      } else {
        return response()->json(['data' => false]);
      }
    } else {
      return response()->json(['data' => 'No valid email or password provided'], 500);
    }
  }
}
