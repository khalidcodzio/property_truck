<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PressReleaseModel extends Model
{
    
    protected $table = 'pressRelease';
    protected $fillable = ['admin_id', 'title', 'date', 'shortDescription', 'pdf', 'isActive'];
    protected $guarded = ['id'];

}