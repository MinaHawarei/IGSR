<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseOffering extends Model
{
    protected $fillable = [
        'course_id',
        'semester_id',
        'capacity',
        'enrolled_count',
        'status',
    ];

    protected $casts = [
        'capacity' => 'integer',
        'enrolled_count' => 'integer',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    public function semester()
    {
        return $this->belongsTo(Semester::class, 'semester_id');
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function professors()
    {
        return $this->belongsToMany(User::class, 'course_offering_professors', 'course_offering_id', 'professor_id')
            ->withPivot('role')
            ->withTimestamps();
    }

    public function assignments()
    {
        return $this->hasMany(Assignment::class);
    }

    public function exams()
    {
        return $this->hasMany(Exam::class);
    }

    public function lessons()
    {
        return $this->hasMany(CourseLesson::class);
    }

    public function scopeOpen($query)
    {
        return $query->where('status', 'open');
    }

    public function scopeClosed($query)
    {
        return $query->where('status', 'closed');
    }

    public function hasSpace(): bool
    {
        return $this->enrolled_count < $this->capacity;
    }
}
