<?php

namespace App\Http\Controllers;

use App\Models\OperationalCost;
use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OperationalCostController extends Controller
{
    public function index()
    {
        $costs = OperationalCost::with(['creator', 'material'])->latest('expense_date')->paginate(10);
        $materials = Material::all();

        return view('costs.index', compact('costs', 'materials'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'description' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'expense_date' => 'required|date',
            'category' => 'required|string',
            'material_id' => 'nullable|exists:materials,id',
            'quantity' => 'nullable|required_with:material_id|numeric|min:1',
        ]);

        DB::transaction(function () use ($validated) {
            $cost = OperationalCost::create([
                'description' => $validated['description'],
                'amount' => $validated['amount'],
                'expense_date' => $validated['expense_date'],
                'category' => $validated['category'],
                'created_by' => Auth::id(),
                'material_id' => $validated['material_id'] ?? null,
                'quantity' => $validated['quantity'] ?? null,
            ]);

            if (!empty($validated['material_id'])) {
                $material = Material::find($validated['material_id']);
                $material->increment('stock', $validated['quantity']);
            }
        });

        return redirect()->route('costs.index')->with('success', 'Biaya tercatat & Stok diperbarui (jika ada).');
    }

    public function edit(OperationalCost $cost)
    {
        if (Auth::user()->role !== 'owner') abort(403);
        
        $materials = Material::all();
        return view('costs.edit', compact('cost', 'materials'));
    }

    public function update(Request $request, OperationalCost $cost)
    {
        if (Auth::user()->role !== 'owner') abort(403);

        $validated = $request->validate([
            'description' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'expense_date' => 'required|date',
            'category' => 'required|string',
            'material_id' => 'nullable|exists:materials,id',
            'quantity' => 'nullable|required_with:material_id|numeric|min:1',
        ]);

        DB::transaction(function () use ($validated, $cost) {
            // 1. REVERT: Kembalikan stok lama (Jika dulu beli barang)
            if ($cost->material_id && $cost->quantity) {
                $oldMaterial = Material::find($cost->material_id);
                if ($oldMaterial) {
                    $oldMaterial->decrement('stock', $cost->quantity);
                }
            }

            // 2. UPDATE: Simpan data baru
            $cost->update([
                'description' => $validated['description'],
                'amount' => $validated['amount'],
                'expense_date' => $validated['expense_date'],
                'category' => $validated['category'],
                'material_id' => $validated['material_id'] ?? null,
                'quantity' => $validated['quantity'] ?? null,
            ]);

            // 3. APPLY: Tambahkan stok baru (Jika update ini beli barang)
            if (!empty($validated['material_id'])) {
                $newMaterial = Material::find($validated['material_id']);
                $newMaterial->increment('stock', $validated['quantity']);
            }
        });

        return redirect()->route('costs.index')->with('success', 'Biaya diperbarui & Stok dikoreksi.');
    }

    public function destroy(OperationalCost $cost)
    {
        if (Auth::user()->role !== 'owner') abort(403);

        DB::transaction(function () use ($cost) {
            // Jika biaya ini dulu menambah stok, batalkan penambahannya
            if ($cost->material_id && $cost->quantity) {
                $material = Material::find($cost->material_id);
                if ($material) {
                    $material->decrement('stock', $cost->quantity);
                }
            }
            
            $cost->delete();
        });

        return redirect()->route('costs.index')->with('success', 'Biaya dihapus & Stok dibatalkan.');
    }
}