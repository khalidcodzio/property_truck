<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AmenityModel extends Model
{
    
    protected $table = 'amenites';
    protected $fillable = ['admin_id', 'title', 'isActive', 'image'];
    protected $guarded = ['id'];

}