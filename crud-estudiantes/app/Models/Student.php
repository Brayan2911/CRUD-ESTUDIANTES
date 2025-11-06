<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = ['name', 'email', 'career_id', 'semester'];

    public function career()
    {
        return $this->belongsTo(Career::class);
    }
}
