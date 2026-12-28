<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\DailyTip;
use App\Models\Education;
use App\Models\MythFact;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredEducations = Education::with('category')
            ->where('is_featured', true)
            ->latest()
            ->take(6)
            ->get();

        $categories = Category::withCount('educations')->get();

        $dailyTips = DailyTip::where('is_active', true)
            ->latest()
            ->get();

        $mythFacts = MythFact::where('is_active', true)
            ->inRandomOrder()
            ->take(3)
            ->get();

        return view('home', compact(
            'featuredEducations',
            'categories',
            'dailyTips',
            'mythFacts'
        ));
    }

    public function educations(Request $request)
    {
        $categories = Category::withCount('educations')->get();
        $selectedCategory = $request->query('category');
        $search = $request->query('q');

        $educations = Education::with('category')
            ->when($selectedCategory, function ($query, $categorySlug) {
                $query->whereHas('category', function ($q) use ($categorySlug) {
                    $q->where('slug', $categorySlug);
                });
            })
            ->when($search, function ($query, $keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('title', 'like', "%{$keyword}%")
                        ->orWhere('short_summary', 'like', "%{$keyword}%");
                });
            })
            ->orderByDesc('is_featured')
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('educations.index', compact(
            'educations',
            'categories',
            'selectedCategory',
            'search'
        ));
    }

    public function showEducation(string $slug)
    {
        $education = Education::with('category')
            ->where('slug', $slug)
            ->firstOrFail();

        $education->increment('views');

        $relatedEducations = Education::with('category')
            ->where('category_id', $education->category_id)
            ->where('id', '!=', $education->id)
            ->latest()
            ->take(3)
            ->get();

        return view('educations.show', compact('education', 'relatedEducations'));
    }
}
