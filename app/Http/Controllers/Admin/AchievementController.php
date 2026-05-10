<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Achievement;

class AchievementController extends Controller
{
     // Show all achievements with search feature
    public function index(Request $request)
    {
        $query = Achievement::query();

        // search keyword
        if ($request->has('search')) {
            $search = $request->search;
            $query->where('full_name', 'like', "%$search%")
                ->orWhere('student_id', 'like', "%$search%")
                ->orWhere('award', 'like', "%$search%");
        }

        $achievements = $query->orderBy('created_at', 'desc')->get();
        return view('admin.achievements', compact('achievements'));
    }

    // Approve an achievement entry
    public function approve($id)
    {
        $achievement = Achievement::findOrFail($id);
        $achievement->status = 'approved';
        $achievement->save();

        return back()->with('success', 'Achievement approved.');
    }

    // Reject
    public function reject($id)
    {
        $achievement = Achievement::findOrFail($id);
        $achievement->status = 'rejected';
        $achievement->save();

        return back()->with('success', 'Achievement rejected.');
    }

    // Delete
    public function destroy($id)
    {
        $achievement = Achievement::findOrFail($id);
        $achievement->delete();

        return back()->with('success', 'Achievement deleted.');
    }

    // Show the edit form
    public function edit($id)
    {
        $achievement = Achievement::findOrFail($id);
        return view('admin.edit_achievement', compact('achievement'));
    }

    // Update
    public function update(Request $request, $id)
    {
        $achievement = Achievement::findOrFail($id);

        $request->validate([
            'full_name' => 'required',
            'student_id' => 'required',
            'award' => 'required',
            'year' => 'required|integer',
        ]);

        $achievement->update($request->only('full_name', 'student_id', 'award', 'year'));

        return redirect('/admin/achievements')->with('success', 'Achievement updated successfully.');
    }

    // Alternate achievements listing
    public function achievements(Request $request)
    {
        $query = $request->input('search');

        $achievements = Achievement::query()
            ->when($query, function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                ->orWhere('student_id', 'like', "%{$query}%")
                ->orWhere('event_title', 'like', "%{$query}%")
                ->orWhere('competition_id', 'like', "%{$query}%")
                ->orWhere('award', 'like', "%{$query}%");
            })
            ->orderBy('competition_id')
            ->get();

        return view('dashboard', compact('achievements'));
    }

}
