<?php

namespace App\Http\Controllers;

use App\Models\Field;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FieldController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $fields = Field::latest()->get();
        return view('fields.index', compact('fields'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (Auth::user()->role !== 'owner') {
            abort(403, 'Hanya Owner yang boleh menambah lahan.');
        }
        return view('fields.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (Auth::user()->role !== 'owner') {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'size_hectares' => 'required|numeric|min:0',
            'status' => 'required|in:active,resting,harvest_ready',
        ]);

        Field::create($validated);

        return redirect()->route('fields.index')->with('success', 'Lahan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Field $field)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Field $field)
    {
        return view('fields.edit', compact('field'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Field $field)
    {
        $user = Auth::user();

        if ($user->role === 'owner') {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'location' => 'nullable|string|max:255',
                'size_hectares' => 'required|numeric|min:0',
                'status' => 'required|in:active,resting,harvest_ready',
            ]);
            $field->update($validated);
        } elseif ($user->role === 'staff') {
            $validated = $request->validate([
                'status' => 'required|in:active,resting,harvest_ready',
            ]);
            $field->update(['status' => $validated['status']]);
        }

        return redirect()->route('fields.index')->with('success', 'Data lahan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Field $field)
    {
        if (Auth::user()->role !== 'owner') {
            abort(403, 'Hanya Owner yang dapat menghapus lahan.');
        }

        $field->delete();
        return redirect()->route('fields.index')->with('success', 'Lahan berhasil dihapus.');
    }
}
