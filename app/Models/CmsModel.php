<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CmsModel extends Model
{
    
    protected $table = 'cms';
    protected $fillable = ['admin_id', 'page', 'section', 'content'];
    protected $guarded = ['id'];

    public function updateCms($data)
    {
        $this->updateOrCreate(['admin_id' => $data->admin_id, 'page' => $data->page, 'section' => $data->section], ['content' => $data->content]);
    }

    public function getCms($page, $section)
    {
        return $this->where('page', $page)->where('section', $section)->value('content');
    }

}