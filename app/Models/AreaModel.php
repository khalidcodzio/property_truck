<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AreaModel extends Model
{
    
    protected $table = 'areas';
    protected $fillable = ['admin_id', 'cityId', 'name', 'status'];
    protected $guarded = ['id'];

}