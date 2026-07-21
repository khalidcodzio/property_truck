<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuModel extends Model
{
    
    protected $table = 'menu';
    protected $fillable = ['admin_id', 'name', 'isActive', 'assign', 'data'];
    protected $guarded = ['id'];

}