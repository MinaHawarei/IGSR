<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRoleRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:100', Rule::unique('roles', 'name')],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', 'distinct', 'exists:permissions,name'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $permissions = $this->input('permissions');

        if (!is_array($permissions)) {
            $permissions = [];
        }

        $this->merge([
            'name' => $this->sanitizeString($this->input('name')),
            'permissions' => collect($permissions)
                ->filter(fn (mixed $permission): bool => is_string($permission))
                ->map(fn (string $permission): string => trim($permission))
                ->filter(fn (string $permission): bool => $permission !== '')
                ->unique()
                ->values()
                ->all(),
        ]);
    }

    private function sanitizeString(mixed $value): ?string
    {
        if (!is_string($value)) {
            return null;
        }

        $sanitized = trim(strip_tags($value));

        return $sanitized === '' ? null : $sanitized;
    }
}

