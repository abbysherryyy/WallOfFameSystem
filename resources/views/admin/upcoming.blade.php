@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">

<div class="admin-upcoming container">
    <h2>Upcoming Competitions</h2>

    <!-- Add Competition Form -->
    <form action="{{ url('/competitions') }}" method="POST" class="add-form">
        @csrf
        <input type="text" name="title" placeholder="Competition Title" required>
        <input type="date" name="date" required>
        <textarea name="description" placeholder="Description" required></textarea>
        <button type="submit">Add Competition</button>
    </form>

    <!-- Competition List -->
    <table class="competition-table">
        <thead>
            <tr>
                <th>Title</th>
                <th>Date</th>
                <th>Description</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($competitions as $competition)
                <tr>
                    <td>{{ $competition->title }}</td>
                    <td>{{ \Carbon\Carbon::parse($competition->date)->format('d M Y') }}</td>
                    <td>{{ $competition->description }}</td>
                    <td>
                        <form method="POST" action="{{ url('/competitions/'.$competition->id) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-delete">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">No competitions found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
