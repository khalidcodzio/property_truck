<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BannerModel extends Model
{
    
    protected $table = 'banners';
    protected $fillable = ['admin_id', 'title', 'description', 'buttonName', 'buttonUrl', 'isActive', 'bannerImage', 'mobileBannerImage', 'page'];
    protected $guarded = ['id'];

}