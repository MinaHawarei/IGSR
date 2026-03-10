<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseLesson extends Model
{
    protected $fillable = [
        'course_offering_id',
        'title',
        'description',
        'type',
        'file_url',
        'video_url',
        'order_index',
    ];

    protected $casts = [
        'order_index' => 'integer',
    ];

    public function courseOffering()
    {
        return $this->belongsTo(CourseOffering::class);
    }
}
