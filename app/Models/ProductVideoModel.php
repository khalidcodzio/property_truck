<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductVideoModel extends Model
{
    
    protected $table = 'productVideo';
    protected $fillable = ['admin_id', 'title', 'video', 'isActive'];
    protected $guarded = ['id'];

}