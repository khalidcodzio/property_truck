<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutPageModel extends Model
{
    
    protected $table = 'about_page';
    protected $fillable = ['admin_id', 'banner', 'whoWeAre', 'recentAwards'];
    protected $guarded = ['id'];

}