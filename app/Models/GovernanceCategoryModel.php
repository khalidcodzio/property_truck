<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GovernanceCategoryModel extends Model
{
    
    protected $table = 'governanceCategory';
    protected $fillable = ['admin_id', 'title', 'isActive'];
    protected $guarded = ['id'];

}