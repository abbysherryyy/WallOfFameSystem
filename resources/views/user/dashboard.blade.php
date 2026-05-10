@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">

<div class="admin-content">
    <div class="welcome-card">
        <h2>Welcome, {{ Auth::user()->name }}!</h2>
        <p>You're logged into the Wall of Fame Management System as a student.</p>

        <div class="card-body">
            <p>In this system, you can:</p>
            <ul>
                <li> Submit your achievements for recognition</li>
                <li> View the status of your submissions</li>
                <li> Check upcoming competitions you can join</li>
            </ul>
            <p>Please use the navigation bar above to access each section.</p>
        </div>
    </div>
</div>
@endsection
