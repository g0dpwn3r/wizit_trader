<?php

namespace App;

use Hash;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
  protected $email;
  protected $password;

  protected $fillable = ['email', 'password', 'remember_token', 'created_at', 'updated_at'];
  protected $table = 'users';

  public function hashPassword($val)  {
    return Hash::make($val);
  }
}
