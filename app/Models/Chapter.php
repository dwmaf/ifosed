<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Project;
use App\Models\Section;

class Chapter extends Model
{
    protected $fillable = ['project_id', 'title', 'order_index', 'content'];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function sections()
    {
        return $this->hasMany(Section::class)->orderBy('order_index');
    }
}
