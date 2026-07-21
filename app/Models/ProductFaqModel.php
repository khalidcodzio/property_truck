<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductFaqModel extends Model
{
    
    protected $table = 'productFaq';
    protected $fillable = ['admin_id', 'title', 'description', 'isActive'];
    protected $guarded = ['id'];

}