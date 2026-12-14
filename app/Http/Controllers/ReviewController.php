<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use App\Models\Tenant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function create(Request $request, Order $order): View
    {
        abort_if($order->user_id === null, 403);
        abort_unless((int) $order->user_id === (int) $request->user()->id, 403);
        abort_unless($order->status === 'completed', 403);

        $order->load(['tenant', 'items.product', 'reviews']);

        return view('customer.reviews.create', [
            'order' => $order,
        ]);
    }

    public function store(Request $request, Order $order): RedirectResponse
    {
        abort_if($order->user_id === null, 403);
        abort_unless((int) $order->user_id === (int) $request->user()->id, 403);
        abort_unless($order->status === 'completed', 403);

        $userId = (int) $request->user()->id;

        $validated = $request->validate([
            'order_item_id' => [
                'required',
                'uuid',
                Rule::exists('order_items', 'id')->where(fn ($query) => $query->where('order_id', $order->id)),
                Rule::unique('reviews', 'order_item_id')->where(fn ($query) => $query->where('user_id', $userId)),
            ],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1500'],
        ]);

        $orderItem = OrderItem::query()
            ->where('id', $validated['order_item_id'])
            ->where('order_id', $order->id)
            ->firstOrFail();

        Review::create([
            'tenant_id' => $order->tenant_id,
            'user_id' => $userId,
            'product_id' => $orderItem->product_id,
            'order_id' => $order->id,
            'order_item_id' => $orderItem->id,
            'rating' => (int) $validated['rating'],
            'comment' => $validated['comment'] ?? null,
        ]);

        return redirect()
            ->route('customer.orders.show', $order)
            ->with('success', 'Ulasan berhasil dikirim. Terima kasih!');
    }

    public function tenantIndex(Tenant $tenant): View
    {
        Gate::authorize('viewAny', [Product::class, $tenant]);

        $reviews = Review::query()
            ->where('tenant_id', $tenant->id)
            ->with(['user', 'product', 'order'])
            ->latest()
            ->paginate(15);

        $averageRating = round((float) Review::query()
            ->where('tenant_id', $tenant->id)
            ->avg('rating'), 1);

        return view('tenant.reviews.index', [
            'tenant' => $tenant,
            'reviews' => $reviews,
            'averageRating' => $averageRating,
        ]);
    }
}
