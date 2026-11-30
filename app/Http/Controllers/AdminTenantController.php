<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Tenant;
use App\Models\TenantStaff;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminTenantController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorizePlatformAdmin($request);

        $search = trim((string) $request->query('q', ''));
        $status = trim((string) $request->query('status', ''));

        $tenants = Tenant::query()
            ->withCount(['products', 'orders', 'staff'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('slug', 'like', "%{$search}%")
                        ->orWhere('address', 'like', "%{$search}%");
                });
            })
            ->when(in_array($status, ['active', 'pending', 'inactive', 'suspended'], true), function ($query) use ($status): void {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.tenants.index', [
            'tenants' => $tenants,
            'search' => $search,
            'status' => $status,
        ]);
    }

    public function create(Request $request): View
    {
        $this->authorizePlatformAdmin($request);

        return view('admin.tenants.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizePlatformAdmin($request);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'alpha_dash', 'unique:tenants,slug'],
            'address' => ['required', 'string', 'max:1000'],
            'description' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', 'string', Rule::in(['active', 'inactive', 'suspended'])],
            'owner_email' => ['nullable', 'email', 'exists:users,email'],
        ], [
            'owner_email.exists' => 'Email pemilik belum terdaftar di platform.',
        ]);

        $slug = $validated['slug'] ?? '';
        if ($slug === '') {
            $baseSlug = Str::slug($validated['name']);
            $slug = $baseSlug;
            $counter = 2;

            while (Tenant::query()->where('slug', $slug)->exists()) {
                $slug = "{$baseSlug}-{$counter}";
                $counter++;
            }
        }

        $tenant = Tenant::query()->create([
            'name' => $validated['name'],
            'slug' => $slug,
            'address' => $validated['address'],
            'description' => $validated['description'] ?? null,
            'status' => $validated['status'],
        ]);

        if (! empty($validated['owner_email'])) {
            $owner = User::query()->where('email', $validated['owner_email'])->first();

            if ($owner !== null) {
                TenantStaff::query()->firstOrCreate(
                    ['tenant_id' => $tenant->id, 'user_id' => $owner->id],
                    ['role' => 'owner', 'is_active' => true],
                );
            }
        }

        AuditLog::record(
            actorId: $request->user()?->id,
            action: 'tenant.created',
            description: "Mendaftarkan tenant baru {$tenant->name} ({$tenant->slug}) dengan status {$tenant->status}.",
            tenantId: $tenant->id,
            subjectType: Tenant::class,
            subjectId: (string) $tenant->id,
            metadata: [
                'status' => $tenant->status,
                'owner_email' => $validated['owner_email'] ?? null,
            ],
            ipAddress: $request->ip(),
        );

        return to_route('admin.tenants.show', $tenant)
            ->with('success', 'Tenant baru berhasil didaftarkan.');
    }

    public function show(Request $request, Tenant $tenant): View
    {
        $this->authorizePlatformAdmin($request);

        $tenant->load([
            'staff.user',
            'orders' => fn ($query) => $query->latest()->limit(5),
        ])->loadCount(['products', 'categories', 'orders', 'inventoryUnits']);

        $auditLogs = AuditLog::query()
            ->with('actor')
            ->where('tenant_id', $tenant->id)
            ->latest('created_at')
            ->limit(10)
            ->get();

        return view('admin.tenants.show', [
            'tenant' => $tenant,
            'auditLogs' => $auditLogs,
        ]);
    }

    public function updateStatus(Request $request, Tenant $tenant): RedirectResponse
    {
        $this->authorizePlatformAdmin($request);

        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(['active', 'pending', 'inactive', 'suspended'])],
            'reason' => ['nullable', 'string', 'max:500'],
        ]);

        $previousStatus = $tenant->status;
        $newStatus = $validated['status'];

        $tenant->update(['status' => $newStatus]);

        AuditLog::record(
            actorId: $request->user()?->id,
            action: 'tenant.status_updated',
            description: "Mengubah status tenant {$tenant->name} dari {$previousStatus} menjadi {$newStatus}.",
            tenantId: $tenant->id,
            subjectType: Tenant::class,
            subjectId: (string) $tenant->id,
            metadata: [
                'from' => $previousStatus,
                'to' => $newStatus,
                'reason' => $validated['reason'] ?? null,
            ],
            ipAddress: $request->ip(),
        );

        return to_route('admin.tenants.show', $tenant)
            ->with('success', "Status tenant berhasil diubah menjadi {$newStatus}.");
    }

    private function authorizePlatformAdmin(Request $request): void
    {
        abort_unless((bool) $request->user()?->isPlatformAdmin(), 403);
    }
}
