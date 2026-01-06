<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = ['title', 'user_id', 'metadata'];

    protected $casts = [
        'metadata' => 'array',
    ];

    public function chapters()
    {
        return $this->hasMany(Chapter::class)->orderBy('order_index');
    }
}
