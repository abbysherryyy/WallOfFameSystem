<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Competition;

class CompetitionController extends Controller
{
    // Display all upcoming competitions for the admin tab
    public function index()
    {
        $competitions = Competition::orderBy('date', 'asc')->get();
        return view('admin.upcoming', compact('competitions'));
    }

    // Store a new competition
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'date' => 'required|date|after_or_equal:today',
            'description' => 'required|string',
        ]);

        Competition::create([
            'title' => $request->title,
            'date' => $request->date,
            'description' => $request->description,
        ]);

        return redirect()->back()->with('success', 'Competition added successfully.');
    }

    // Delete an existing competition
    public function destroy($id)
    {
        $competition = Competition::findOrFail($id);
        $competition->delete();

        return redirect()->back()->with('success', 'Competition deleted.');
    }

    public function publicIndex()
    {
        $competitions = Competition::orderBy('date', 'asc')->get();
        return view('upcoming', compact('competitions'));
    }

    
}
