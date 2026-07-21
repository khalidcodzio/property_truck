<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MeetingModel extends Model
{
    
    protected $table = 'meetings';
    protected $fillable = ['admin_id', 'title', 'slug', 'meetings', 'isActive'];
    protected $guarded = ['id'];

}