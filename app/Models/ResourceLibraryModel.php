<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResourceLibraryModel extends Model
{
    
    protected $table = 'resourceLibrary';
    protected $fillable = ['admin_id', 'title', 'pdf', 'thumbnail', 'isActive'];
    protected $guarded = ['id'];

}