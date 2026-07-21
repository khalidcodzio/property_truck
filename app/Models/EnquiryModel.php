<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EnquiryModel extends Model
{
    
    protected $table = 'enquiries';
    protected $fillable = ['page', 'name', 'email', 'phone', 'message'];
    protected $guarded = ['id'];

}