@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">

<div class="admin-content">
    <!--Welcome message card-->
    <div class="welcome-card">
        <h2>Welcome, Admin!</h2>
        <p>You're logged into the Wall of Fame Management System.</p>

        <div class="card-body">
            <p>This system allows you to:</p>
            <ul>
                <li> Approve or reject student achievements</li>
                <li> Edit or delete submissions</li>
                <li> Manage upcoming competitions</li>
            </ul>
            <p>Please use the navigation bar above to access each section.</p>
        </div>
    </div>
</div>
@endsection
