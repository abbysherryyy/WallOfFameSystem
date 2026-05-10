@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/public.css') }}">

<section class="public-achievements">
    <h2 class="section-title">Student Achievements</h2>

    <!-- Search Bar -->
    <form method="GET" action="{{ url('/view') }}" class="search-form">
        <input type="text" name="search" placeholder="Search by name, ID, course, or event..." value="{{ request('search') }}">
        <button type="submit">Search</button>
    </form>

    <!-- Achievement Cards -->
    <div class="achievement-grid">
        @forelse ($achievements as $achievement)
            <div class="achievement-card">
                <img src="{{ asset('storage/' . $achievement->photo) }}" alt="Photo">
                <div class="card-body">
                    <h3>{{ $achievement->name }}</h3>
                    <p><strong>ID:</strong> {{ $achievement->id_number }}</p>
                    <p><strong>Course:</strong> {{ $achievement->course }}</p>
                    <p><strong>Event:</strong> {{ $achievement->event_title }}</p>
                    <p><strong>Award:</strong> {{ $achievement->award }}</p>
                </div>
            </div>
        @empty
            <p class="no-results">No achievements found.</p>
        @endforelse
    </div>
</section>
@endsection
