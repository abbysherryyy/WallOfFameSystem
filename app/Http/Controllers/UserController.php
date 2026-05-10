<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Achievement;
use App\Models\Competition;
use Illuminate\Support\Str;

class UserController extends Controller
{
    public function dashboard()
    {
        return view('user.dashboard');
    }

    public function publicAchievements()
    {
        $achievements = Achievement::where('status', 'approved')->get();
        return view('achievements', compact('achievements'));
    }

    public function searchAchievements(Request $request)
    {
        $query = $request->input('query');

        $achievements = Achievement::where('status', 'approved')
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%$query%")
                  ->orWhere('student_id', 'like', "%$query%")
                  ->orWhere('award', 'like', "%$query%")
                  ->orWhere('event_title', 'like', "%$query%");
            })->get();

        return view('achievements', compact('achievements'));
    }

    public function publicCompetitions()
    {
        $competitions = Competition::orderBy('date')->get(); // or filter future dates only
        return view('upcoming', compact('competitions'));
    }

    public function showSubmitForm()
    {
        return view('submit');
    }

    public function submitAchievement(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'student_id' => 'required|regex:/^[A-Z]{3}\d{4}-\d{3}$/',
            'course' => 'required|string',
            'event_title' => 'required|string',
            'award' => 'required|string',
            'participation' => 'required|in:Individual,Group',
            'date' => 'required|date',
            'remarks' => 'nullable|string',
            'photo' => 'required|image|mimes:jpeg,jpg,png|max:2048',
        ]);

        // Check for existing group competition
        $competition_id = null;
        if ($validated['participation'] === 'Group') {
            $match = Achievement::where('event_title', $validated['event_title'])
                ->where('award', $validated['award'])
                ->where('participation', 'Group')
                ->where('date', $validated['date'])
                ->first();

            if ($match) {
                $competition_id = $match->competition_id;
            }
        }

        if (!$competition_id) {
            $competition_id = 'CMP' . now()->format('YmdHis') . Str::upper(Str::random(1));
        }

        // Upload photo
        $photo = $request->file('photo');
        $photoName = time() . '_' . $photo->getClientOriginalName();
        $photo->storeAs('public/photos', $photoName);

        // Store achievement
        Achievement::create([
            'name' => $validated['name'],
            'student_id' => $validated['student_id'],
            'course' => $validated['course'],
            'event_title' => $validated['event_title'],
            'award' => $validated['award'],
            'participation' => $validated['participation'],
            'date' => $validated['date'],
            'remarks' => $validated['remarks'],
            'photo' => 'photos/' . $photoName,
            'competition_id' => $competition_id,
            'status' => 'pending',
        ]);

        return redirect()->route('user.dashboard')->with('success', 'Your achievement has been submitted and is pending approval.');
    }
}
