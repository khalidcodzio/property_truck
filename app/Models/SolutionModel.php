<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SolutionModel extends Model
{
    
    protected $table = 'solutions';
    protected $fillable = ['admin_id', 'category', 'subcategory', 'title', 'slug', 'shortDescription', 'description', 'thumbnail', 'isActive', 'technicalSpecification', 'label', 'thickness', 'sku', 'standardSpecification', 'areaOfUsage', 'brochure', 'technicalDataSheet', 'image1', 'image2', 'image3', 'image4', 'features', 'benefits', 'certifications', 'faqs', 'videos'];
    protected $guarded = ['id'];

}