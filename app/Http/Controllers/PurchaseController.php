<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PurchaseController extends Controller
{
    public function index()
    {
        $purchases = Purchase::with('items.item', 'items.brand')->latest()->get();
        return view('purchases.index', compact('purchases'));
    }

    public function create()
    {
        Gate::authorize('admin-only');
        return view('purchases.create');
    }

    public function store(Request $request)
    {
        Gate::authorize('admin-only');
        // Store is handled by Livewire component
        return redirect()->route('purchases.index');
    }

    public function edit(Purchase $purchase)
    {
        Gate::authorize('admin-only');
        return view('purchases.edit', compact('purchase'));
    }

    public function update(Request $request, Purchase $purchase)
    {
        Gate::authorize('admin-only');
        // Update is handled by Livewire component
        return redirect()->route('purchases.index');
    }

    public function destroy(Purchase $purchase)
    {
        Gate::authorize('admin-only');
        $purchase->delete();
        return redirect()->route('purchases.index')->with('message', 'Purchase deleted.');
    }
}
