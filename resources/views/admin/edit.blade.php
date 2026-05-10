@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">

<div class="edit-achievement container">
    <h2>Edit Achievement</h2>

    <!-- Form to update an existing achievement -->
    <form method="POST" action="{{ url('/admin/achievements/'.$achievement->id) }}">
        @csrf
        @method('PUT')

        <label>Full Name</label>
        <input type="text" name="name" value="{{ $achievement->name }}" required>

        <label>ID Number</label>
        <input type="text" name="student_id" value="{{ $achievement->student_id }}" required>

        <label>Course</label>
            <select name="course" required>
                <option value="">-- Select Course --</option>
                @php
                    $courses = [
                        "Diploma in Computer Science",
                        "Diploma in Business Studies",
                        "Diploma in Accounting",
                        "Diploma in Landscape & Horticulture",
                        "Certificate of Finance, Accounting and Business"
                    ];
                @endphp
                @foreach ($courses as $course)
                    <option value="{{ $course }}" {{ old('course') == $course ? 'selected' : '' }}>{{ $course }}</option>
                @endforeach
            </select>

        <label>Event Title</label>
        <input type="text" name="event_title" value="{{ $achievement->event_title }}" required>

        <label>Award/Placing</label>
            <select name="award" required>
                <option value="">-- Select Award --</option>
                @php
                    $awards = ["Champion", "1st Runner-Up", "2nd Runner-Up", "Gold", "Silver", "Bronze"];
                @endphp
                @foreach ($awards as $award)
                    <option value="{{ $award }}" {{ old('award') == $award ? 'selected' : '' }}>{{ $award }}</option>
                @endforeach
            </select>

        <label>Status</label>
        <select name="status">
            <option value="pending" {{ $achievement->status == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="approved" {{ $achievement->status == 'approved' ? 'selected' : '' }}>Approved</option>
            <option value="rejected" {{ $achievement->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
        </select>

        <button type="submit">Update</button>
    </form>
</div>
@endsection
