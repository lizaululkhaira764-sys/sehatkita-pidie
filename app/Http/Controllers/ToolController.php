<?php

namespace App\Http\Controllers;

use App\Models\MythFact;

class ToolController extends Controller
{
    public function index()
    {
        return view('tools.index');
    }

    public function quiz()
    {
        $mythFacts = MythFact::where('is_active', true)
            ->get(['id', 'statement', 'is_fact', 'explanation']);

        return view('tools.quiz', compact('mythFacts'));
    }
}
