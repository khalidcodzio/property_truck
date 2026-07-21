<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyDocsModel extends Model
{
    
    protected $table = 'properties_docs';
    protected $fillable = ['propertyId', 'document', 'name', 'path'];
    protected $guarded = ['id'];

}