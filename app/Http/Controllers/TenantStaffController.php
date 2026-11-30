<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTenantStaffRequest;
use App\Models\AuditLog;
use App\Models\Tenant;
use App\Models\TenantStaff;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TenantStaffController extends Controller
{
    public function index(Request $request, Tenant $tenant): View
    {
        $this->authorizeOwner($request, $tenant);

        $staffMembers = $tenant->staff()
            ->with('user')
            ->orderByDesc('is_active')
            ->orderBy('role')
            ->get();

        return view('tenant.staff.index', [
            'tenant' => $tenant,
            'staffMembers' => $staffMembers,
        ]);
    }

    public function store(StoreTenantStaffRequest $request, Tenant $tenant): RedirectResponse
    {
        $validated = $request->validated();

        $user = User::query()
            ->where('email', $validated['email'])
            ->firstOrFail();

        $alreadyMember = $tenant->staff()
            ->where('user_id', $user->id)
            ->exists();

        if ($alreadyMember) {
            return back()
                ->withErrors(['email' => 'Pengguna tersebut sudah terdaftar di tim toko ini.'])
                ->withInput();
        }

        $staff = $tenant->staff()->create([
            'user_id' => $user->id,
            'role' => $validated['role'],
            'is_active' => true,
        ]);

        AuditLog::record(
            actorId: $request->user()?->id,
            action: 'tenant_staff.added',
            description: "Menambahkan {$user->name} ({$user->email}) sebagai {$validated['role']} di {$tenant->name}.",
            tenantId: $tenant->id,
            subjectType: TenantStaff::class,
            subjectId: (string) $staff->id,
            metadata: ['role' => $validated['role']],
            ipAddress: $request->ip(),
        );

        return to_route('tenant.staff.index', $tenant)
            ->with('success', 'Anggota tim berhasil ditambahkan.');
    }

    public function toggleStatus(Request $request, Tenant $tenant, TenantStaff $staff): RedirectResponse
    {
        $this->authorizeOwner($request, $tenant);

        abort_unless((int) $staff->tenant_id === (int) $tenant->id, 404);

        if ((int) $staff->user_id === (int) $request->user()?->id) {
            return to_route('tenant.staff.index', $tenant)
                ->withErrors(['staff' => 'Anda tidak dapat menonaktifkan akses akun Anda sendiri.']);
        }

        $staff->update([
            'is_active' => ! $staff->is_active,
        ]);

        AuditLog::record(
            actorId: $request->user()?->id,
            action: $staff->is_active ? 'tenant_staff.activated' : 'tenant_staff.deactivated',
            description: ($staff->is_active ? 'Mengaktifkan' : 'Menonaktifkan')." akses staf ID #{$staff->id} di {$tenant->name}.",
            tenantId: $tenant->id,
            subjectType: TenantStaff::class,
            subjectId: (string) $staff->id,
            metadata: ['is_active' => $staff->is_active],
            ipAddress: $request->ip(),
        );

        $message = $staff->is_active
            ? 'Akses staf berhasil diaktifkan kembali.'
            : 'Akses staf berhasil dinonaktifkan.';

        return to_route('tenant.staff.index', $tenant)
            ->with('success', $message);
    }

    private function authorizeOwner(Request $request, Tenant $tenant): void
    {
        $user = $request->user();

        $isOwner = $user !== null && $user->tenantStaff()
            ->where('tenant_id', $tenant->id)
            ->where('role', 'owner')
            ->where('is_active', true)
            ->exists();

        abort_unless($isOwner, 403);
    }
}
