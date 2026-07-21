<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuItemModel extends Model
{
    
    protected $table = 'menuItem';
    protected $fillable = ['admin_id', 'name', 'link', 'description', 'thumbnail', 'clickable', 'megamenu', 'submenu1', 'submenu2', 'submenu3', 'submenu4', 'isActive'];
    protected $guarded = ['id'];

}