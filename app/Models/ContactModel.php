<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactModel extends Model
{
    
    protected $table = 'contact';
    protected $fillable = ['name', 'email', 'phone', 'enquiryType', 'message', 'enquiry'];
    protected $guarded = ['id'];

}