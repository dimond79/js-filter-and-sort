<?php

namespace App;

use Illuminate\Database\Eloquent\Model;


class University extends Model
{
    protected $fillable = [
        'apply_count',
    ];
    public function course()
    {
        return $this->hasMany(Course::class);
    }
    public function country()
    {
        return $this->belongsTo(Country::class);
    }
}
