<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvestorModel extends Model
{
    
    protected $table = 'investors';
    protected $fillable = ['admin_id', 'name', 'designation', 'address', 'thumbnail', 'phone1', 'phone2', 'email1', 'email2', 'isActive'];
    protected $guarded = ['id'];

}