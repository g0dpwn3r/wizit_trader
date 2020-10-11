<?php

namespace App\Http\Controllers;

use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function index() {
      return view('register');
    }

    public function checkemail(Request $request, User $user)  {
      if($request->filled('reg_email'))  {
        $validator = $request->validate(['reg_email' => 'required|string|email']);
        $response = $request->only('reg_email');
        $data = $user::where('email', $response['reg_email'])->first();
        if($response['reg_email'] == $user->email)  {
          return response()->json(['data' => true, 'message' => __('validation.email_check_true')]);
        } else {
          return response()->json(['data' => false, 'message' => __('validation.email_check_false')]);
        }
      } else {
        return response()->json(['message' => __('validation.filled')], 500);
      }
    }

    public function checkpassword(Request $request) {
      if($request->filled('reg_password'))  {
        $validator = $request->validate(['reg_password' => 'required|min:6']);
        if(!$validator->fails()) {
          return response()->json(['data' => true, 'message' => __('password_check_true')]);
        }
      } else {
        return response()->json(['message' => __('validation.filled')], 500);
      }
    }

    public function register(Request $request, User $user)  {
      if($request->filled(['reg_email', 'reg_password']))  {
        $request->validate([
          'reg_email' => 'required|string|email',
          'reg_password' => 'required|string'
        ]);
        $response = $request->only('reg_email', 'reg_password', '_token');
        $user->email = $response['reg_email'];
        $user->password = $user->hashPassword($response['reg_password']);
        $user->remember_token = $response['_token'];
        $user->save();
        return redirect()->intended('/');
      } else {
        return response()->json(['message' => __('validation.register_error')], 500);
      }
    }


}
