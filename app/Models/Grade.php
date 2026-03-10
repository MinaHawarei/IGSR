<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    protected $fillable = [
        'enrollment_id',
        'grade',
        'letter_grade',
        'remarks',
        'status',
    ];

    protected $casts = [
        'grade' => 'decimal:2',
    ];

    public function enrollment()
    {
        return $this->belongsTo(Enrollment::class);
    }

    /**
     * Convert numeric grade to letter grade.
     */
    public static function numericToLetter(float $grade): string
    {
        return match (true) {
            $grade >= 90 => 'A',
            $grade >= 85 => 'A-',
            $grade >= 80 => 'B+',
            $grade >= 75 => 'B',
            $grade >= 70 => 'B-',
            $grade >= 65 => 'C+',
            $grade >= 60 => 'C',
            $grade >= 55 => 'C-',
            $grade >= 50 => 'D',
            default => 'F',
        };
    }

    /**
     * Letter grade to GPA points (4.0 scale).
     */
    public static function letterToGpa(string $letter): float
    {
        return match ($letter) {
            'A'  => 4.0,
            'A-' => 3.7,
            'B+' => 3.3,
            'B'  => 3.0,
            'B-' => 2.7,
            'C+' => 2.3,
            'C'  => 2.0,
            'C-' => 1.7,
            'D'  => 1.0,
            default => 0.0,
        };
    }
}
