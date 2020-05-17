<?php

namespace App\Http\Controllers;

use App\User;
use Illuminate\Http\Request;


class RegisterController extends Controller
{
    public function index() {
      return view('register');
    }

    public function checkemail(Request $request)  {
      if($request->filled('reg_email'))  {
        $request->validate(['reg_email' => 'required|string|email']);
        $response = $request->all();
        $user = User::where('email', $response['reg_email'])->first();
        if($response['reg_email'] == $user->email)  {
          return response()->json(['data' => false]);
        } else {
          return response()->json(['data' => 'success']);
        }
      } else {
        return response()->json(['data' => 'No email provided'], 500);
      }
    }

    public function register(Request $request, User $user)  {
      if($request->filled(['reg_email', 'reg_password']))  {
        $request->validate([
          'reg_email' => 'required|string|email',
          'reg_password' => 'required|string'
        ]);
        $response = $request->all();
        $user->email = $response['reg_email'];
        $user->password = password_hash($response['reg_password'], PASSWORD_BCRYPT);
        $user->token = $response['_token'];
        $user->save();
        return response()->json(['data' => 'success']);
      } else {
        return response()->json(['data' => false]);
      }
    }


}
