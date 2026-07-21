<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SolutionCategoryModel extends Model
{
    
    protected $table = 'solution_category';
    protected $fillable = ['admin_id', 'title', 'slug', 'externalLink', 'shortDescription', 'description', 'thumbnail', 'isActive', 'homepage', 'bannerImage', 'promise', 'advantage', 'projects', 'testimonials', 'clients', 'displayOrder', 'homepageImage'];
    protected $guarded = ['id'];

}