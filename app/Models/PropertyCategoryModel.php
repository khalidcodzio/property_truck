<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyCategoryModel extends Model
{
    
    protected $table = 'propertyCategory';
    protected $fillable = ['admin_id', 'listingType', 'name', 'slug', 'status'];
    protected $guarded = ['id'];

}