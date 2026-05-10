<?php


namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Achievement;
use App\Models\Competition;


class AdminController extends Controller
{
    // Show the main admin dashboard with search
    public function dashboard(Request $request)
    {
        $search = $request->input('search');
        $query = Achievement::query();


        if ($search) {
            $query->where('name', 'like', "%$search%")
                ->orWhere('student_id', 'like', "%$search%")
                ->orWhere('event_title', 'like', "%$search%");
        }


        $achievements = $query->orderBy('created_at', 'desc')->get();
        $competitions = Competition::orderBy('date')->get();


        return view('admin.dashboard', compact('achievements', 'competitions'));
    }


    // Show all achievements with optional search
    public function achievements(Request $request)
    {
        $search = $request->input('search');
        $query = Achievement::query();


        if ($search) {
            $query->where('name', 'like', "%$search%")
                  ->orWhere('student_id', 'like', "%$search%")
                  ->orWhere('event_title', 'like', "%$search%");
        }


        $achievements = $query->orderBy('created_at', 'desc')->get();


        return view('admin.achievements', compact('achievements'));
    }


    // Show form to edit achievement
    public function edit($id)
    {
        $achievement = Achievement::findOrFail($id);
        return view('admin.edit', compact('achievement'));
    }


    // Update achievement
    public function update(Request $request, $id)
    {
        $achievement = Achievement::findOrFail($id);


        $request->validate([
            'name' => 'required',
            'student_id' => 'required',
            'course' => 'required',
            'event_title' => 'required',
            'award' => 'required',
            'status' => 'required',
        ]);


        $achievement->update($request->all());


        return redirect('/admin/achievements')->with('success', 'Achievement updated.');
    }


    // Delete competition in achievement
    public function destroy($id)
    {
        $achievement = Achievement::findOrFail($id);
        $achievement->delete();

        return back()->with('success', 'Achievement deleted.');
    }

    // Show upcoming competitions
    public function showUpcoming()
    {
        $competitions = Competition::orderBy('date')->get();
        return view('admin.upcoming', compact('competitions'));
    }

    // Delete competition in competition
    public function deleteCompetition($id)
    {
        $competition = Competition::findOrFail($id);
        $competition->delete();


        return redirect()->back()->with('success', 'Competition deleted.');
    }
}
