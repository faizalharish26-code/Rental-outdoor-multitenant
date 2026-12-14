<?php

namespace App\Http\Controllers;

use App\Models\Dispute;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Tenant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DisputeController extends Controller
{
    public function create(Request $request, Order $order): View
    {
        abort_if($order->user_id === null, 403);
        abort_unless((int) $order->user_id === (int) $request->user()->id, 403);

        $order->load(['tenant', 'items.product']);

        return view('customer.disputes.create', [
            'order' => $order,
        ]);
    }

    public function storeCustomerDispute(Request $request, Order $order): RedirectResponse
    {
        abort_if($order->user_id === null, 403);
        abort_unless((int) $order->user_id === (int) $request->user()->id, 403);

        $validated = $request->validate([
            'order_item_id' => ['nullable', 'uuid', 'exists:order_items,id'],
            'reason' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        if (! empty($validated['order_item_id'])) {
            $belongsToOrder = OrderItem::query()
                ->where('id', $validated['order_item_id'])
                ->where('order_id', $order->id)
                ->exists();

            abort_unless($belongsToOrder, 422);
        }

        Dispute::create([
            'tenant_id' => $order->tenant_id,
            'user_id' => $request->user()->id,
            'order_id' => $order->id,
            'order_item_id' => $validated['order_item_id'] ?? null,
            'reason' => $validated['reason'],
            'description' => $validated['description'] ?? null,
            'status' => 'open',
            'fine_amount' => 0,
        ]);

        return redirect()
            ->route('customer.orders.show', $order)
            ->with('success', 'Laporan sengketa berhasil dikirim ke pihak toko.');
    }

    public function recordReturnDamage(Request $request, Tenant $tenant, Order $order): RedirectResponse
    {
        abort_unless($request->user()?->managesTenant($tenant) === true, 403);
        abort_unless((int) $order->tenant_id === (int) $tenant->id, 404);

        $validated = $request->validate([
            'order_item_id' => ['nullable', 'uuid', 'exists:order_items,id'],
            'damage_notes' => ['required', 'string', 'max:2000'],
            'fine_amount' => ['required', 'numeric', 'min:0'],
        ]);

        if (! empty($validated['order_item_id'])) {
            $belongsToOrder = OrderItem::query()
                ->where('id', $validated['order_item_id'])
                ->where('order_id', $order->id)
                ->exists();

            abort_unless($belongsToOrder, 422);
        }

        DB::transaction(function () use ($order, $tenant, $validated, $request): void {
            Dispute::create([
                'tenant_id' => $tenant->id,
                'user_id' => $order->user_id ?? $request->user()?->id,
                'order_id' => $order->id,
                'order_item_id' => $validated['order_item_id'] ?? null,
                'reason' => 'Kerusakan saat pengembalian barang',
                'description' => $validated['damage_notes'],
                'status' => (float) $validated['fine_amount'] > 0 ? 'under_review' : 'resolved',
                'fine_amount' => $validated['fine_amount'],
                'resolution_notes' => 'Dicatat oleh operasional toko saat inspeksi pengembalian.',
                'resolved_at' => (float) $validated['fine_amount'] > 0 ? null : now(),
            ]);
        });

        return back()->with('success', 'Catatan kondisi pengembalian dan denda kerusakan tersimpan.');
    }
}
