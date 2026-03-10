<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, TwoFactorAuthenticatable, HasRoles;

    protected $fillable = [
        'name',
        'user_name',
        'email',
        'acadimic_email',
        'password',
        'status',
        'program_id',
        'department_id',
        'national_id',
        'phone_number',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function program()
    {
        return $this->belongsTo(Program::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class, 'user_id');
    }

    public function teachingOfferings()
    {
        return $this->belongsToMany(CourseOffering::class, 'course_offering_professors', 'professor_id', 'course_offering_id')
            ->withPivot('role')
            ->withTimestamps();
    }

    public function scopeSearchTerm(Builder $query, ?string $term): Builder
    {
        if (!$term) {
            return $query;
        }

        return $query->where(function (Builder $searchQuery) use ($term): void {
            $searchQuery->where('name', 'like', "%{$term}%")
                ->orWhere('email', 'like', "%{$term}%")
                ->orWhere('acadimic_email', 'like', "%{$term}%");
        });
    }

    public function scopeFilterRole(Builder $query, ?string $roleName): Builder
    {
        if (!$roleName) {
            return $query;
        }

        return $query->whereHas('roles', function (Builder $roleQuery) use ($roleName): void {
            $roleQuery->where('name', $roleName);
        });
    }

    public function scopeFilterCategory(Builder $query, ?string $category): Builder
    {
        if (!$category) {
            return $query;
        }

        return $query->whereHas('roles', function (Builder $roleQuery) use ($category): void {
            $roleQuery->where('name', $category);
        });
    }

    public function scopeFilterDepartment(Builder $query, ?int $departmentId): Builder
    {
        if (!$departmentId) {
            return $query;
        }

        return $query->where('department_id', $departmentId);
    }

    public function scopeFilterProgram(Builder $query, ?int $programId): Builder
    {
        if (!$programId) {
            return $query;
        }

        return $query->where('program_id', $programId);
    }

    public function scopeFilterStatus(Builder $query, ?string $status): Builder
    {
        if (!$status) {
            return $query;
        }

        return $query->where('status', $status);
    }

    public function scopeSortByOption(Builder $query, string $sort): Builder
    {
        return match ($sort) {
            'oldest' => $query->orderBy('created_at'),
            'name' => $query->orderBy('name'),
            default => $query->orderByDesc('created_at'),
        };
    }
}
