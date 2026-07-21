<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogCategoryModel extends Model
{
    
    protected $table = 'blogCategory';
    protected $fillable = ['admin_id', 'title', 'slug', 'shortDescription', 'description', 'thumbnail', 'isActive'];
    protected $guarded = ['id'];

}