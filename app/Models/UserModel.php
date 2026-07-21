<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserModel extends Model
{
    
    protected $table = 'users';
    protected $fillable = ['name', 'email', 'phone', 'password', 'userType', 'isVerified', 'status', 'token', 'tokenExpiry'];
    protected $guarded = ['id'];

}