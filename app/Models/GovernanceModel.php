<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GovernanceModel extends Model
{
    
    protected $table = 'governance';
    protected $fillable = ['admin_id', 'title', 'category', 'page', 'link', 'isActive'];
    protected $guarded = ['id'];

}