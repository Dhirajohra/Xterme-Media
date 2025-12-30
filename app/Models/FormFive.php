<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormFive extends Model
{
    protected $guarded = [];
    protected $casts = [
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
