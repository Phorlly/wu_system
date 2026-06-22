<?php
namespace App\Models;

use App\Models\Student;
use Illuminate\Database\Eloquent\Model;

class Shift extends Model
{
    protected $fillable = [
        'name',
        'start_time',
        'end_time',
    ];

    public function students()
    {
        return $this->hasMany(Student::class);
    }
}
