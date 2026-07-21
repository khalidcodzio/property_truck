<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TestimonialModel extends Model
{
    
    protected $table = 'testimonials';
    protected $fillable = ['admin_id', 'type', 'name', 'designation', 'image', 'iframe', 'isActive'];
    protected $guarded = ['id'];

}