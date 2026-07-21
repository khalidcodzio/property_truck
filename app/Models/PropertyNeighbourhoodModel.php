<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\AreaModel;

class PropertyNeighbourhoodModel extends Model
{
    
    protected $table = 'properties_neighbourhood';
    protected $fillable = ['propertyId', 'areaId'];
    protected $guarded = ['id'];

    public function neighbourhood() {
        return $this->belongsTo(AreaModel::class, 'areaId');
    }

}