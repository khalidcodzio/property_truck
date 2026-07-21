<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageModel extends Model
{
    
    protected $table = 'pages';
    protected $fillable = ['admin_id', 'title', 'slug', 'description', 'isActive'];
    protected $guarded = ['id'];

}