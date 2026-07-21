<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NewsletterModel extends Model
{
    
    protected $table = 'newsletter';
    protected $fillable = ['admin_id', 'email'];
    protected $guarded = ['id'];

}