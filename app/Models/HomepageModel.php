<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomepageModel extends Model
{
    
    protected $table = 'homepage';
    protected $fillable = ['admin_id', 'features', 'mission', 'customerStories'];
    protected $guarded = ['id'];

}