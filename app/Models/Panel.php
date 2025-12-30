<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Panel extends Model
{
    protected $guarded = [];
    public function batch(){
        return $this->belongsTo(Batch::class);
    }
    public function tasks(){
        return $this->hasMany(Task::class);
    }
    public function formOne(){
        return $this->hasOne(FormOne::class);
    }
    public function formTwo(){
        return $this->hasOne(FormTwo::class);
    }
    public function formThree(){
        return $this->hasOne(FormThree::class);
    }
    public function formFour(){
        return $this->hasOne(FormFour::class);
    }
    public function formFive(){
        return $this->hasOne(FormFive::class);
    }

}
