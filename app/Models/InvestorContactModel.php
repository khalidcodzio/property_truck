<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvestorContactModel extends Model
{
    
    protected $table = 'investorContact';
    protected $fillable = ['admin_id', 'title', 'slug', 'section1', 'section2', 'section3', 'isActive'];
    protected $guarded = ['id'];

}