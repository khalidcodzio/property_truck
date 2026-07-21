<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DepartmentModel extends Model
{
    
    protected $table = 'department';
    protected $fillable = ['admin_id', 'title', 'slug', 'isActive', 'displayOrder'];
    protected $guarded = ['id'];

}