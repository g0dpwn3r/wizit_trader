<?php

namespace App;

use Hash;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable implements MustVerifyEmail
{
  protected $email;
  protected $password;

  protected $fillable = ['email', 'password', 'remember_token', 'created_at', 'updated_at'];
  protected $hidden = ['password', 'remember_token'];
  protected $table = 'users';

  public function getAuthPassword() {
    return $this->password;
  }
}
