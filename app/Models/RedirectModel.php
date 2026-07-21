<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RedirectModel extends Model
{
    
    protected $table = 'redirect';
    protected $fillable = ['admin_id', 'oldUrl', 'newUrl'];
    protected $guarded = ['id'];

}