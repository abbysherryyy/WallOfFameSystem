@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
<link rel="stylesheet" href="{{ asset('css/public.css') }}">


<div class="container">
    <h2 class="page-title">Upcoming Competitions</h2>

    <div class="competition-grid">
        @forelse ($competitions as $competition)
            <div class="competition-card">
                <div class="competition-content">
                    <h3>{{ $competition->title }}</h3>
                    <p><strong>Date:</strong> {{ \Carbon\Carbon::parse($competition->date)->format('d M Y') }}</p>
                    <p><strong>Description:</strong> {{ $competition->description }}</p>
                </div>
            </div>
        @empty
            <p>No upcoming competitions at the moment.</p>
        @endforelse
    </div>
</div>
@endsection
