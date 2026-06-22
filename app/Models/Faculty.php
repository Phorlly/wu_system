<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faculty extends Model
{
    protected $fillable = [
        'campus_id',
        'code',
        'name_kh',
        'name_en',
    ];

    public function campus()
    {
        return $this->belongsTo(Campus::class);
    }

    public function majors()
    {
        return $this->hasMany(Major::class);
    }
}
