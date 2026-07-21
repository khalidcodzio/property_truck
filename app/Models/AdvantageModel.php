<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdvantageModel extends Model
{
    
    protected $table = 'advantages';
    protected $fillable = ['admin_id', 'title', 'description', 'image', 'isActive'];
    protected $guarded = ['id'];

}