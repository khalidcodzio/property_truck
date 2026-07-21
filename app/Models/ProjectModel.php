<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectModel extends Model
{
    
    protected $table = 'projects';
    protected $fillable = ['admin_id', 'title', 'slug', 'price', 'location', 'completionDate', 'area', 'yieldRatio', 'propertyType', 'homeBanner', 'aboutSection', 'amenitySection', 'locationSection', 'videoSection', 'footerImage', 'builderLogo', 'gallerySection', 'displayOnHome', 'status'];
    protected $guarded = ['id'];

}