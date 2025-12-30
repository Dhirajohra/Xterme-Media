<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormOne extends Model
{
    protected $casts = [
        'images' => 'array',
        'is_completed' => 'boolean',
    ];

    protected $guarded = [];
    public function panel()
    {
        return $this->belongsTo(Panel::class);
    }

    public function task()
    {
        return $this->belongsTo(Task::class);
    }
}
