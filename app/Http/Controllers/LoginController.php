<?php

namespace App\Http\Controllers;

use Hash;
use Auth;

use App\User;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;


class LoginController extends Controller
{
  public function login(Request $request, User $user) {
    if($request->filled(['login_email', 'login_password'])) {
      $validator = $request->validate([
       'login_email'    => 'required|string|email',
       'login_password' => 'required|string'
      ]);
      $response = $request->only('login_email', 'login_password', 'login_remember');
      if(Auth::attempt(['email' => $response['login_email'], 'password' => $response['login_password']], $response['login_remember'])) {
        return redirect('/');
      } else {
        return response()->json(['message' => __('auth.failed')], 500);
      }
    } else {
      return response()->json(['message' => __('auth.error')], 500);
    }
  }

  protected function guard()  {
    return Auth::guard('web');
  }
}
