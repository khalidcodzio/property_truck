<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\AmenityModel;

class PropertyAmenityModel extends Model
{
    
    protected $table = 'properties_amenity';
    protected $fillable = ['propertyId', 'amenityId'];
    protected $guarded = ['id'];

    public function amenity() {
        return $this->belongsTo(AmenityModel::class, 'amenityId');
    }

}