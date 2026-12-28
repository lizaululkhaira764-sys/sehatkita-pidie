<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DailyTip;
use Illuminate\Http\Request;

class TipController extends Controller
{
    public function index()
    {
        $tips = DailyTip::latest()->paginate(12);

        return view('admin.tips.index', compact('tips'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tip_text' => ['required', 'string', 'max:400'],
            'category_label' => ['required', 'string', 'max:60'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        DailyTip::create([
            'tip_text' => $validated['tip_text'],
            'category_label' => $validated['category_label'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.tips.index')
            ->with('success', 'Tips harian berhasil ditambahkan.');
    }

    public function update(Request $request, DailyTip $tip)
    {
        $validated = $request->validate([
            'tip_text' => ['required', 'string', 'max:400'],
            'category_label' => ['required', 'string', 'max:60'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $tip->update([
            'tip_text' => $validated['tip_text'],
            'category_label' => $validated['category_label'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.tips.index')
            ->with('success', 'Tips harian berhasil diperbarui.');
    }

    public function destroy(DailyTip $tip)
    {
        $tip->delete();

        return redirect()->route('admin.tips.index')
            ->with('success', 'Tips harian berhasil dihapus.');
    }
}
