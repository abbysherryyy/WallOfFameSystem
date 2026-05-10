@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
<link rel="stylesheet" href="{{ asset('css/public.css') }}">

<div class="container">
    <h2 class="page-title">Wall of Fame – Achievements</h2>

    <!-- Search Bar -->
    <form action="{{ route('achievements.search') }}" method="GET" class="search-form">
        <input type="text" name="query" placeholder="Search by name, ID, award, or event..." value="{{ request('query') }}">
        <button type="submit">Search</button>
    </form>

    <!-- Achievements Cards -->
    <div class="achievement-grid">
        @forelse ($achievements as $achievement)
            <div class="achievement-card">
                <div class="achievement-photo">
                    <img src="{{ asset('storage/' . $achievement->photo) }}" alt="Achievement Photo" width="150">
                    <p>{{ asset('storage/' . $achievement->photo) }}</p>
                    <img src="{{ asset('storage/' . $achievement->photo) }}" alt="Test Image" width="150">
                </div>
                <div class="achievement-details">
                    <h3>{{ $achievement->name }}</h3>
                    <p><strong>ID:</strong> {{ $achievement->student_id }}</p>
                    <p><strong>Event:</strong> {{ $achievement->event_title }}</p>
                    <p><strong>Award:</strong> {{ $achievement->award }}</p>
                    <p><strong>Remarks:</strong> {{ $achievement->remarks }}</p>
                </div>
            </div>
        @empty
            <p>No achievements found.</p>
        @endforelse
    </div>
</div>
@endsection
