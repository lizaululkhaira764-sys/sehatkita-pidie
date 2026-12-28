<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Education;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class EducationController extends Controller
{
    public function index()
    {
        $educations = Education::with('category')->latest()->paginate(10);

        return view('admin.educations.index', compact('educations'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.educations.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:200'],
            'short_summary' => ['required', 'string', 'max:500'],
            'key_points' => ['required', 'array', 'min:1'],
            'key_points.*' => ['required', 'string', 'max:300'],
            'read_time' => ['required', 'integer', 'min:1', 'max:60'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_featured' => ['nullable', 'boolean'],
        ]);

        $keyPoints = array_values(array_filter(
            array_map('trim', $validated['key_points']),
            fn ($item) => $item !== ''
        ));

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $this->uploadImage($request->file('image'), $validated['title']);
        }

        Education::create([
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'slug' => $this->uniqueSlug($validated['title']),
            'short_summary' => $validated['short_summary'],
            'key_points' => $keyPoints,
            'image_path' => $imagePath,
            'read_time' => $validated['read_time'],
            'is_featured' => $request->boolean('is_featured'),
        ]);

        return redirect()->route('admin.educations.index')
            ->with('success', 'Materi edukasi berhasil ditambahkan.');
    }

    public function edit(Education $education)
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.educations.edit', compact('education', 'categories'));
    }

    public function update(Request $request, Education $education)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:200'],
            'short_summary' => ['required', 'string', 'max:500'],
            'key_points' => ['required', 'array', 'min:1'],
            'key_points.*' => ['required', 'string', 'max:300'],
            'read_time' => ['required', 'integer', 'min:1', 'max:60'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_featured' => ['nullable', 'boolean'],
        ]);

        $keyPoints = array_values(array_filter(
            array_map('trim', $validated['key_points']),
            fn ($item) => $item !== ''
        ));

        $imagePath = $education->image_path;
        if ($request->hasFile('image')) {
            $this->deleteImage($education->image_path);
            $imagePath = $this->uploadImage($request->file('image'), $validated['title']);
        }

        $slug = $education->slug;
        if ($validated['title'] !== $education->title) {
            $slug = $this->uniqueSlug($validated['title'], $education->id);
        }

        $education->update([
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'slug' => $slug,
            'short_summary' => $validated['short_summary'],
            'key_points' => $keyPoints,
            'image_path' => $imagePath,
            'read_time' => $validated['read_time'],
            'is_featured' => $request->boolean('is_featured'),
        ]);

        return redirect()->route('admin.educations.index')
            ->with('success', 'Materi edukasi berhasil diperbarui.');
    }

    public function destroy(Education $education)
    {
        $this->deleteImage($education->image_path);
        $education->delete();

        return redirect()->route('admin.educations.index')
            ->with('success', 'Materi edukasi berhasil dihapus.');
    }

    private function uploadImage($file, string $title): string
    {
        $uploadDir = public_path('uploads/educations');
        File::ensureDirectoryExists($uploadDir);

        $filename = time() . '_' . Str::slug(Str::limit($title, 40, '')) . '.' . $file->getClientOriginalExtension();
        $file->move($uploadDir, $filename);

        return $filename;
    }

    private function deleteImage(?string $filename): void
    {
        if (! $filename) {
            return;
        }

        $path = public_path('uploads/educations/' . $filename);
        if (File::exists($path)) {
            File::delete($path);
        }
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $counter = 1;

        while (Education::where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
