<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommitteeModel extends Model
{
    
    protected $table = 'committee';
    protected $fillable = ['admin_id', 'department', 'name', 'slug', 'shortDescription', 'description', 'thumbnail', 'isActive', 'displayOrder', 'position', 'designation', 'din', 'visibility', 'pageHeading'];
    protected $guarded = ['id'];

}