<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    protected $fillable = [
        'major_id',
        'code',
        'name',
        'credit',
        'year_level',
        'semester_no',
    ];

    public function major()
    {
        return $this->belongsTo(Major::class);
    }

    public function courseOfferings()
    {
        return $this->hasMany(CourseOffering::class);
    }
}
