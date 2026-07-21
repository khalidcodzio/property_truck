<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogModel extends Model
{
    
    protected $table = 'blogs';
    protected $fillable = ['admin_id', 'category', 'title', 'slug', 'shortDescription', 'description', 'thumbnail', 'author', 'isActive', 'date'];
    protected $guarded = ['id'];

}