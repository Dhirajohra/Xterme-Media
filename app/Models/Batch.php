<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Batch extends Model
{
    protected $guarded = [];
    public function panels(){
        return $this->hasMany(Panel::class);
    }
}
