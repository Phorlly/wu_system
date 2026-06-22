<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Campus extends Model
{
    protected $fillable = [
        'code',
        'name_kh',
        'name_en',
    ];

    public function faculties()
    {
        return $this->hasMany(Faculty::class);
    }
}
