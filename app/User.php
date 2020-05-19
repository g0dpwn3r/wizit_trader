<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{

  protected $email;
  protected $password;
  protected $remember_token;

  protected $guard = 'web';

  protected $fillable = ['email', 'password', 'remember_token', 'created_at', 'updated_at'];
  protected $table = 'users';
}
