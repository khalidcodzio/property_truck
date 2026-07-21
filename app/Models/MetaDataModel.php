<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MetaDataModel extends Model
{
    
    protected $table = 'metaData';
    protected $fillable = ['admin_id', 'module', 'contentId', 'metaTitle', 'metaDescription', 'canonicalUrl', 'ogTitle', 'ogDescription', 'ogImage', 'ogUrl', 'ogType', 'twitterTitle', 'twitterDescription', 'twitterImage', 'twitterCard', 'schemaData', 'metaRobots'];
    protected $guarded = ['id'];

}