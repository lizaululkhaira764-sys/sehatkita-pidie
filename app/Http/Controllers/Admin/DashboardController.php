<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\DailyTip;
use App\Models\Education;
use App\Models\MythFact;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCategories = Category::count();
        $totalEducations = Education::count();
        $totalViews = Education::sum('views');
        $totalMyths = MythFact::count();
        $totalTips = DailyTip::count();

        $categoriesChart = Category::withCount('educations')
            ->orderBy('name')
            ->get(['id', 'name', 'color_hex']);

        $recentEducations = Education::with('category')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalCategories',
            'totalEducations',
            'totalViews',
            'totalMyths',
            'totalTips',
            'categoriesChart',
            'recentEducations'
        ));
    }
}
