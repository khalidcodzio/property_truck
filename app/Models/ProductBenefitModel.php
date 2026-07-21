<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductBenefitModel extends Model
{
    
    protected $table = 'productBenefit';
    protected $fillable = ['admin_id', 'title', 'thumbnail', 'isActive'];
    protected $guarded = ['id'];

}