<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PdfModel extends Model
{
    
    protected $table = 'pdf';
    protected $fillable = ['admin_id', 'title', 'pdf', 'page', 'isActive', 'externalLink'];
    protected $guarded = ['id'];

}