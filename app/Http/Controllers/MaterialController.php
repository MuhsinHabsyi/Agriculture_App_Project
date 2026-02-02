<?php

namespace App\Http\Controllers;

use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MaterialController extends Controller
{
    public function index()
    {
        $materials = Material::all();
        return view('materials.index', compact('materials'));
    }

    public function store(Request $request)
    {
        if (Auth::user()->role !== 'owner') {
            abort(403, 'Hanya Owner yang dapat menambah data master barang.');
        }

        $validated = $request->validate([
            'name' => 'required|string',
            'type' => 'required|string',
            'unit' => 'required|string',
        ]);

        Material::create($validated);

        return back()->with('success', 'Jenis material baru ditambahkan.');
    }

    public function edit(Material $material)
    {
        if (Auth::user()->role !== 'owner') abort(403);
        return view('materials.edit', compact('material'));
    }

    public function update(Request $request, Material $material)
    {
        if (Auth::user()->role !== 'owner') abort(403);

        $validated = $request->validate([
            'name' => 'required|string',
            'type' => 'required|string',
            'unit' => 'required|string',
            // Stok biasanya tidak diedit manual disini, tapi lewat Op. Cost
            // Kecuali untuk 'Stock Opname' (koreksi selisih)
            'stock' => 'required|numeric|min:0',
        ]);

        $material->update($validated);

        return redirect()->route('materials.index')->with('success', 'Data material diperbarui.');
    }

    public function destroy(Material $material)
    {
        if (Auth::user()->role !== 'owner') abort(403);

        // Hapus data (Relasi di database sudah setNullOnDelete, jadi aman)
        $material->delete();

        return redirect()->route('materials.index')->with('success', 'Material dihapus.');
    }
}
