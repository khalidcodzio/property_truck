<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductFeatureModel extends Model
{
    
    protected $table = 'productFeature';
    protected $fillable = ['admin_id', 'title', 'thumbnail', 'isActive'];
    protected $guarded = ['id'];

}