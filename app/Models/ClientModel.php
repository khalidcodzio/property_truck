<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientModel extends Model
{
    
    protected $table = 'clients';
    protected $fillable = ['admin_id', 'title', 'thumbnail', 'isActive'];
    protected $guarded = ['id'];

}