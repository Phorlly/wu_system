<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    protected $fillable = [
        'course_offering_id',
        'exam_type',
        'exam_date',
        'room',
    ];

    public function courseOffering()
    {
        return $this->belongsTo(CourseOffering::class);
    }
}
