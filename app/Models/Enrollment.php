<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    protected $fillable = [
        'user_id',
        'course_offering_id',
        'enrolled_at',
        'withdrawn_at',
        'status',
    ];

    protected $casts = [
        'enrolled_at' => 'datetime',
        'withdrawn_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function courseOffering()
    {
        return $this->belongsTo(CourseOffering::class, 'course_offering_id');
    }

    public function grade()
    {
        return $this->hasOne(Grade::class);
    }
}
