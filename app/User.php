<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class User extends Model
{
  protected $email;
  protected $password;
  protected $token;

  protected $fillable = ['email', 'password','token' ,'created_at', 'updated_at'];
  protected $table = 'users
}
