<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeadModel extends Model
{
    
    protected $table = 'leads';
    protected $fillable = ['propertyId', 'enquiryType', 'page', 'name', 'email', 'phone', 'message'];
    protected $guarded = ['id'];

}