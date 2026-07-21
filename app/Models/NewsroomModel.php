<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NewsroomModel extends Model
{
    
    protected $table = 'newsroom';
    protected $fillable = ['admin_id', 'title', 'slug', 'shortDescription', 'description', 'thumbnail', 'isActive', 'homepage', 'pinImage', 'link', 'bannerImage', 'date'];
    protected $guarded = ['id'];

}