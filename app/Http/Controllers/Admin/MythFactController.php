<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MythFact;
use Illuminate\Http\Request;

class MythFactController extends Controller
{
    public function index()
    {
        $myths = MythFact::latest()->paginate(12);

        return view('admin.myths.index', compact('myths'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'statement' => ['required', 'string', 'max:500'],
            'is_fact' => ['required', 'boolean'],
            'explanation' => ['required', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        MythFact::create([
            'statement' => $validated['statement'],
            'is_fact' => (bool) $validated['is_fact'],
            'explanation' => $validated['explanation'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.myth-facts.index')
            ->with('success', 'Soal Mitos vs Fakta berhasil ditambahkan.');
    }

    public function update(Request $request, MythFact $mythFact)
    {
        $validated = $request->validate([
            'statement' => ['required', 'string', 'max:500'],
            'is_fact' => ['required', 'boolean'],
            'explanation' => ['required', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $mythFact->update([
            'statement' => $validated['statement'],
            'is_fact' => (bool) $validated['is_fact'],
            'explanation' => $validated['explanation'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.myth-facts.index')
            ->with('success', 'Soal Mitos vs Fakta berhasil diperbarui.');
    }

    public function destroy(MythFact $mythFact)
    {
        $mythFact->delete();

        return redirect()->route('admin.myth-facts.index')
            ->with('success', 'Soal Mitos vs Fakta berhasil dihapus.');
    }
}
