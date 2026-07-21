<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyPageModel extends Model
{
    
    protected $table = 'propertyPages';
    protected $fillable = ['admin_id', 'title', 'slug', 'description', 'banner', 'properties', 'status'];
    protected $guarded = ['id'];

}