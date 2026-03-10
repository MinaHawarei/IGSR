<?php

namespace App\Http\Requests\Admin;

use App\Models\Program;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'user_name' => ['required', 'string', 'max:255', Rule::unique('users', 'user_name')],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')],
            'acadimic_email' => ['nullable', 'string', 'email', 'max:255', Rule::unique('users', 'acadimic_email')],
            'password' => ['required', 'confirmed', Password::defaults()],
            'status' => ['nullable', 'string', 'max:50'],
            'program_id' => ['nullable', 'integer', 'exists:programs,id'],
            'department_id' => ['nullable', 'integer', 'exists:departments,id'],
            'national_id' => ['nullable', 'string', 'max:50', Rule::unique('users', 'national_id')],
            'phone_number' => ['nullable', 'string', 'max:30', Rule::unique('users', 'phone_number')],
            'roles' => ['required', 'array', 'min:1'],
            'roles.*' => ['string', 'distinct', 'exists:roles,name'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => $this->sanitizeString($this->input('name')),
            'user_name' => $this->sanitizeString($this->input('user_name')),
            'email' => $this->normalizeEmail($this->input('email')),
            'acadimic_email' => $this->normalizeEmail($this->input('acadimic_email')),
            'status' => $this->sanitizeString($this->input('status')),
            'national_id' => $this->sanitizeString($this->input('national_id')),
            'phone_number' => $this->sanitizeString($this->input('phone_number')),
            'roles' => $this->normalizeRoles($this->input('roles')),
        ]);
    }

    /**
     * @param \Illuminate\Validation\Validator $validator
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator): void {
            $programId = $this->input('program_id');
            $departmentId = $this->input('department_id');

            if (!$programId || !$departmentId) {
                return;
            }

            $programBelongsToDepartment = Program::query()
                ->where('id', $programId)
                ->where('department_id', $departmentId)
                ->exists();

            if (!$programBelongsToDepartment) {
                $validator->errors()->add('program_id', 'Selected program does not belong to the selected department.');
            }
        });
    }

    private function sanitizeString(mixed $value): ?string
    {
        if (!is_string($value)) {
            return null;
        }

        $sanitized = trim(strip_tags($value));

        return $sanitized === '' ? null : $sanitized;
    }

    private function normalizeEmail(mixed $value): ?string
    {
        $sanitized = $this->sanitizeString($value);

        return $sanitized ? strtolower($sanitized) : null;
    }

    /**
     * @return array<int, string>
     */
    private function normalizeRoles(mixed $value): array
    {
        if (!is_array($value)) {
            return [];
        }

        return collect($value)
            ->filter(fn (mixed $role): bool => is_string($role))
            ->map(fn (string $role): string => trim($role))
            ->filter(fn (string $role): bool => $role !== '')
            ->unique()
            ->values()
            ->all();
    }
}
