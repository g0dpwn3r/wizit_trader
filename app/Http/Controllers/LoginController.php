<?php

namespace App\Http\Controllers;

use Hash;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;


class LoginController extends Controller
{
  public function login(Request $request) {
    if($request->filled(['login_email', 'login_password'])) {
      $validator = $request->validate([
     'login_email'    => 'required|string|email',
     'login_password' => 'required|string'
      ]);
      $response = $request->only('login_email', 'login_password');
      $user = User::where('email', $response['login_email'])->first();
      if(Auth::guard('api')->attempt(['email' => $response['login_email'], 'password' => $response['login_password']])) {
        return redirect()->intended('/');
      } else {
        return response()->json(['errors' => 'No valid credentials']);
      }
    } else {
      return response()->json(['errors' => 'No data provided']);
    }
  }

  protected function guard()  {
    return Auth::guard('api');
  }
}
