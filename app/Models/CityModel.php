<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CityModel extends Model
{
    
    protected $table = 'cities';
    protected $fillable = ['admin_id', 'countryId', 'stateId', 'city', 'slug', 'status'];
    protected $guarded = ['id'];

}