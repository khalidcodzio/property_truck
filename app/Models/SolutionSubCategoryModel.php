<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SolutionSubCategoryModel extends Model
{
    
    protected $table = 'solution_subcategory';
    protected $fillable = ['admin_id', 'category_id', 'title', 'slug', 'shortDescription', 'description', 'thumbnailImage', 'isActive', 'bannerImage'];
    protected $guarded = ['id'];

}