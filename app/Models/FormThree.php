<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormThree extends Model
{
    protected $guarded = [];
     protected $casts = [
        'images' => 'array',
        'is_completed' => 'boolean',
    ];

    public function panel()
    {
        return $this->belongsTo(Panel::class);
    }

    public function task()
    {
        return $this->belongsTo(Task::class);
    }
}
