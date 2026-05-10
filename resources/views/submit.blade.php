@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
<link rel="stylesheet" href="{{ asset('css/public.css') }}">

<div class="admin-content">
    <div class="welcome-card">
        <h2 class="page-title">Wall of Fame - Submit Achievement</h2>

        @if ($errors->any())
            <div class="error">
                <ul>
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('success'))
            <div class="message">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('submit.achievement') }}" enctype="multipart/form-data" class="submit-form">
            @csrf

            <label>Full Name:</label>
            <input type="text" name="name" value="{{ old('name', Auth::user()->name) }}" required><br>

            <label>ID Number:</label>
            <input type="text" name="student_id" value="{{ old('student_id') }}" required><br>

            <label>Course:</label>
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
            </select><br>

            <label>Event Title:</label>
            <input type="text" name="event_title" value="{{ old('event_title') }}" required><br>

            <label>Award/Placing:</label>
            <select name="award" required>
                <option value="">-- Select Award --</option>
                @php
                    $awards = ["Champion", "1st Runner-Up", "2nd Runner-Up", "Gold", "Silver", "Bronze"];
                @endphp
                @foreach ($awards as $award)
                    <option value="{{ $award }}" {{ old('award') == $award ? 'selected' : '' }}>{{ $award }}</option>
                @endforeach
            </select><br>

            <label>Participation Type:</label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="participation" value="Individual" {{ old('participation') == 'Individual' ? 'checked' : '' }}>
                    Individual
                </label>
                <label class="radio-label">
                    <input type="radio" name="participation" value="Group" {{ old('participation') == 'Group' ? 'checked' : '' }}>
                    Group
                </label><br>
            </div>

            <label>Date of Achievement:</label>
            <input type="date" name="date" value="{{ old('date') }}" required><br>

            <label>Remarks (optional):</label>
            <textarea name="remarks" rows="4">{{ old('remarks') }}</textarea><br>

            <label>Photo:</label>
            <input type="file" name="photo" accept="image/*" required><br>

            <input type="submit" value="Submit">
        </form>
    </div>
</div>
@endsection
