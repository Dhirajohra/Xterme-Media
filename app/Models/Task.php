<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $guarded = [];
    public function panel()
    {
        return $this->belongsTo(Panel::class);
    }

    public function tech()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'assigned_by');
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

     public function allFormsCompleted(): bool
    {
        return
            optional($this->formOne)->is_completed &&
            optional($this->formTwo)->is_completed &&
            optional($this->formThree)->is_completed &&
            optional($this->formFour)->is_completed &&
            optional($this->formFive)->is_completed;
    }
    public function isLocked(): bool
    {
        return in_array($this->status, ['submitted', 'approved']);
    }
    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
