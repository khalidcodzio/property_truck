<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductCertificationModel extends Model
{
    
    protected $table = 'productCertification';
    protected $fillable = ['admin_id', 'title', 'thumbnail', 'isActive'];
    protected $guarded = ['id'];

}