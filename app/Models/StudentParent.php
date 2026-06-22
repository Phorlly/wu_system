<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentParent extends Model
{
    protected $fillable = [
        'student_id',
        'name',
        'relationship',
        'phone',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
