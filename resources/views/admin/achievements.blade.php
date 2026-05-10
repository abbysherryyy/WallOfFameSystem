@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">

<div class="admin-achievements container">
    <h2>Student Achievements</h2>

    <!-- Search Form -->
    <form method="GET" action="{{ url('/admin/achievements') }}" class="search-form">
    <input type="text" name="search" placeholder="Search by name, ID, title, or award" value="{{ request('search') }}">
    <button type="submit">Search</button>
    @if(request('search'))
        <a href="{{ url('/admin/achievements') }}" class="reset-button">Reset</a>
    @endif
    </form>


    <!-- Achievements Table -->
    <table class="achievement-table">
    <thead>
        <tr>
            <th>Competition ID</th>
            <th>Student ID</th>
            <th>Name</th>
            <th>Course</th>
            <th>Event Title</th>
            <th>Award</th>
            <th>Participation</th>
            <th>Date</th>
            <th>Remarks</th>
            <th>Photo</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($achievements as $achievement)
            <tr>
                <td>{{ $achievement->competition_id }}</td>
                <td>{{ $achievement->student_id }}</td>
                <td>{{ $achievement->name }}</td>
                <td>{{ $achievement->course }}</td>
                <td>{{ $achievement->event_title }}</td>
                <td>{{ $achievement->award }}</td>
                <td>{{ $achievement->participation }}</td>
                <td>{{ $achievement->date }}</td>
                <td>{{ $achievement->remarks }}</td>
                <td>
                    @if($achievement->photo)
                        <img src="{{ asset('storage/' . $achievement->photo) }}" alt="Photo">
                    @else
                        No photo
                    @endif
                </td>
                <td>{{ ucfirst($achievement->status) }}</td>
                <td>
                    <div class="action-buttons">
                        <form method="POST" action="/admin/achievements/{{ $achievement->id }}" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn-delete" onclick="return confirm('Delete this achievement?')">Delete</button>
                        </form>
                        <a class="btn-edit" href="/admin/achievements/{{ $achievement->id }}/edit">Edit</a>
                        @if($achievement->status == 'pending')
                            <form method="POST" action="/admin/achievements/{{ $achievement->id }}/approve" style="display:inline;">
                                @csrf
                                <button class="btn-approve">Approve</button>
                            </form>
                            <form method="POST" action="/admin/achievements/{{ $achievement->id }}/reject" style="display:inline;">
                                @csrf
                                <button class="btn-reject">Reject</button>
                            </form>
                    @endif
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="12">No records found.</td></tr>
        @endforelse
    </tbody>
    </table>
</div>
@endsection
