<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OurValueModel extends Model
{
    
    protected $table = 'ourValues';
    protected $fillable = ['admin_id', 'title', 'description', 'image', 'isActive'];
    protected $guarded = ['id'];

}