<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyTypeModel extends Model
{
    
    protected $table = 'propertyType';
    protected $fillable = ['admin_id', 'listingType', 'propertyCategory', 'name', 'slug', 'status'];
    protected $guarded = ['id'];

}