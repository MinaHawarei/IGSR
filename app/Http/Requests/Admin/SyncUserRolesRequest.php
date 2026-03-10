<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SyncUserRolesRequest extends FormRequest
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
            'roles' => ['present', 'array'],
            'roles.*' => ['string', 'distinct', 'exists:roles,name'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $roles = $this->input('roles');

        if (!is_array($roles)) {
            $roles = [];
        }

        $normalized = collect($roles)
            ->filter(fn (mixed $role): bool => is_string($role))
            ->map(fn (string $role): string => trim($role))
            ->filter(fn (string $role): bool => $role !== '')
            ->unique()
            ->values()
            ->all();

        $this->merge(['roles' => $normalized]);
    }
}

