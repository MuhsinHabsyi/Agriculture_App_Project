<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Field;
use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ActivityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $activities = Activity::with(['field', 'user'])
            ->latest('activity_date')
            ->paginate(10);

        return view('activities.index', compact('activities'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $fields = Field::whereIn('status', ['active', 'harvest_ready'])->get();

        $seeds = Material::where('type', 'seed')->where('stock', '>', 0)->get();
        $fertilizers = Material::where('type', 'fertilizer')->where('stock', '>', 0)->get();

        return view('activities.create', compact('fields', 'seeds', 'fertilizers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'field_id' => 'required|exists:fields,id',
            'activity_type' => 'required|string',
            'activity_date' => 'required|date',
            'description' => 'nullable|string',
            'material_id' => 'nullable|exists:materials,id',
            'material_quantity_used' => 'nullable|numeric|min:1',
        ]);

        $validated['user_id'] = Auth::id();

        $needsMaterial = in_array($validated['activity_type'], ['Penanaman', 'Pemupukan']);

        if ($needsMaterial) {
            if (empty($validated['material_id']) || empty($validated['material_quantity_used'])) {
                return back()->withErrors(['material_id' => 'Harap pilih bahan dan jumlah yang digunakan.'])->withInput();
            }

            $material = \App\Models\Material::find($validated['material_id']);

            if ($material->stock < $validated['material_quantity_used']) {
                return back()->withErrors(['material_quantity_used' => "Stok tidak cukup! Stok $material->name tersisa: $material->stock $material->unit"])->withInput();
            }

            $material->decrement('stock', $validated['material_quantity_used']);
        }

        Activity::create($validated);

        return redirect()->route('activities.index')->with('success', 'Aktivitas berhasil dicatat & Stok diperbarui (jika ada).');
    }

    /**
     * Display the specified resource.
     */
    public function show(Activity $activity)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Activity $activity)
    {
        if (Auth::user()->role !== 'owner' && Auth::id() !== $activity->user_id) {
            abort(403, 'Anda hanya dapat mengedit laporan anda sendiri.');
        }

        $fields = Field::whereIn('status', ['active', 'harvest_ready'])->get();

        return view('activities.edit', compact('activity', 'fields'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Activity $activity)
    {
        if (Auth::user()->role !== 'owner' && Auth::id() !== $activity->user_id) {
            abort(403);
        }

        $validated = $request->validate([
            'field_id' => 'required|exists:fields,id',
            'activity_type' => 'required|string',
            'activity_date' => 'required|date',
            'description' => 'nullable|string',
        ]);

        $activity->update($validated);

        return redirect()->route('activities.index')->with('success', 'Aktivitas berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Activity $activity)
    {
        if (Auth::user()->role !== 'owner' && Auth::id() !== $activity->user_id) {
            abort(403, 'Anda tidak berhak menghapus data ini.');
        }

        $activity->delete();

        return redirect()->route('activities.index')->with('success', 'Laporan aktivitas dihapus.');
    }
}
