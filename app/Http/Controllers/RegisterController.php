<?php

namespace App\Http\Controllers;

use App\User;
use Illuminate\Http\Request;


class RegisterController extends Controller
{
    public function index() {
      return view('register');
    }

    public function checkemail(Request $request, User $user)  {
      if($request->filled('reg_email'))  {
        $validator = $request->validate(['reg_email' => 'required|string|email']);
        $response = $request->all();
        $user = new User();
        $data = $user::where('email', $response['reg_email']);
        dd($data->email);
        if($response['reg_email'] == $user->email)  {
          return response()->json(['data' => true]);
        } else {
          return response()->json(['data' => false]);
        }
      } else {
        return response()->json(['errors' => 'No email provided'], 500);
      }
    }

    public function checkpassword(Request $request) {
      if($request->filled('reg_password'))  {
        $validator = $request->validate(['reg_password' => 'required|min:6']);
        if(!$validator->fails()) {
          return response()->json(['data' => 'Password valid']);
        }
      }
    }

    public function register(Request $request, User $user)  {
      if($request->filled(['reg_email', 'reg_password']))  {
        $request->validate([
          'reg_email' => 'required|string|email',
          'reg_password' => 'required|string'
        ]);
        $response = $request->only('reg_email', 'reg_password');
        $user->email = $response['reg_email'];
        $user->password = hash::make($response['reg_password']);
        $user->token = $response['_token'];
        $user->save();
        return redirect()->intended('/');
      } else {
        return response()->json(['errors' => 'No valid data provided'], 500);
      }
    }


}
