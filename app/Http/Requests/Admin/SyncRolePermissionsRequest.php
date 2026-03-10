<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SyncRolePermissionsRequest extends FormRequest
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
            'permissions' => ['present', 'array'],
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
            'permissions' => collect($permissions)
                ->filter(fn (mixed $permission): bool => is_string($permission))
                ->map(fn (string $permission): string => trim($permission))
                ->filter(fn (string $permission): bool => $permission !== '')
                ->unique()
                ->values()
                ->all(),
        ]);
    }
}

