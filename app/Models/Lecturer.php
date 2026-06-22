<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lecturer extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'code',
        'name_kh',
        'name_en',
        'phone',
        'email',
    ];

    public function courseOfferings()
    {
        return $this->hasMany(CourseOffering::class);
    }
}
