<?php

namespace App\Http\Controllers;

use App\Models\RiceInventory;
use App\Models\PriceHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RiceInventoryController extends Controller
{
    public function index()
    {
        $stocks = RiceInventory::all();
        $histories = PriceHistory::with(['inventory', 'user'])->latest('changed_at')->take(5)->get();

        return view('rice.index', compact('stocks', 'histories'));
    }

    public function store(Request $request)
    {
        if (Auth::user()->role !== 'owner') abort(403);

        $validated = $request->validate([
            'variety_name' => 'required|string|unique:rice_inventory,variety_name',
            'price_per_kg' => 'required|numeric|min:0',
        ]);

        RiceInventory::create([
            'variety_name' => $validated['variety_name'],
            'price_per_kg' => $validated['price_per_kg'],
            'stock_kg' => 0,
        ]);

        return back()->with('success', 'Varietas beras baru ditambahkan.');
    }

    public function addHarvest(Request $request)
    {
        $validated = $request->validate([
            'rice_inventory_id' => 'required|exists:rice_inventory,id',
            'amount_kg' => 'required|numeric|min:1',
            'harvest_date' => 'required|date',
        ]);

        $rice = RiceInventory::find($validated['rice_inventory_id']);
        $rice->increment('stock_kg', $validated['amount_kg']);
        $rice->update(['last_harvest_date' => $validated['harvest_date']]);

        return back()->with('success', 'Stok hasil panen berhasil ditambahkan ke gudang.');
    }

    public function edit(RiceInventory $rice)
    {
        if (Auth::user()->role !== 'owner') abort(403);

        return view('rice.edit', compact('rice'));
    }

    public function update(Request $request, RiceInventory $rice)
    {
        if (Auth::user()->role !== 'owner') abort(403);

        $validated = $request->validate([
            'variety_name' => 'required|string|max:255|unique:rice_inventory,variety_name,' . $rice->id,
            'price_per_kg' => 'required|numeric|min:0',
            'stock_correction' => 'nullable|numeric|min:0',
        ]);

        DB::transaction(function () use ($request, $rice, $validated) {
            $updateData = [
                'variety_name' => $validated['variety_name'],
            ];

            if ($rice->price_per_kg != $validated['price_per_kg']) {
                PriceHistory::create([
                    'rice_inventory_id' => $rice->id,
                    'old_price' => $rice->price_per_kg,
                    'new_price' => $validated['price_per_kg'],
                    'changed_by' => Auth::id(),
                    'changed_at' => now(),
                ]);

                $updateData['price_per_kg'] = $validated['price_per_kg'];
            }
            if ($request->filled('stock_correction')) {
                $updateData['stock_kg'] = $validated['stock_correction'];
            }
            $rice->update($updateData);
        });

        return redirect()->route('rice.index')->with('success', 'Data varietas beras berhasil diperbarui.');
    }

    public function destroy(RiceInventory $rice)
    {
        if (Auth::user()->role !== 'owner') abort(403);

        $rice->delete();
        return back()->with('success', 'Varietas dihapus.');
    }
}
