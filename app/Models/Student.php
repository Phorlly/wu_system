<?php
namespace App\Models;

use App\Models\StudentParent;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'code',
        "photo",
        'major_id',
        'shift_id',
        'name_kh',
        'name_en',
        'gender',
        'dob',
        'phone',
        'email',
        'address',
        'status',
    ];

    public function major()
    {
        return $this->belongsTo(Major::class);
    }

    public function shift()
    {
        return $this->belongsTo(Shift::class);
    }

    public function parents()
    {
        return $this->hasMany(StudentParent::class);
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }

    public function statusHistories()
    {
        return $this->hasMany(StudentStatusHistory::class);
    }
}

