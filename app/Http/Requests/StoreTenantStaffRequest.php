<?php

namespace App\Http\Requests;

use App\Models\Tenant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTenantStaffRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Tenant $tenant */
        $tenant = $this->route('tenant');

        $user = $this->user();

        if ($user === null) {
            return false;
        }

        return $user->tenantStaff()
            ->where('tenant_id', $tenant->id)
            ->where('role', 'owner')
            ->where('is_active', true)
            ->exists();
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'email', 'exists:users,email'],
            'role' => ['required', 'string', Rule::in(['manager', 'staff', 'owner'])],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'email.exists' => 'Email belum terdaftar sebagai akun pengguna di platform.',
        ];
    }
}
