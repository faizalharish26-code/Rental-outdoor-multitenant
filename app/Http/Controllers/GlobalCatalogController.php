<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GlobalCatalogController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::query()
            ->with('tenant')
            ->latest();

        if ($request->filled('search')) {
            $search = (string) $request->string('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('tenant_id')) {
            $query->where('tenant_id', $request->integer('tenant_id'));
        }

        $products = $query->paginate(12)->withQueryString();

        return view('customer.catalog.index', [
            'products' => $products,
        ]);
    }
}