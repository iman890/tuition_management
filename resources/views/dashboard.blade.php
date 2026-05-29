@extends('layouts.student-dark')

@section('title', 'Student Dashboard - QuickSmart')

@section('content')
<div class="feedback-page-wrapper">
    <div class="feedback-card dashboard-card">
        <h1 class="feedback-title">Student Dashboard</h1>
        <p class="feedback-subtitle">Welcome to QuickSmart Tuition</p>

        <div class="dashboard-info">
            <p><strong>IC:</strong> {{ auth()->user()->ic }}</p>
            <p><strong>Email:</strong> {{ auth()->user()->email }}</p>
        </div>

        <a href="{{ route('feedback.create') }}" class="btn btn-feedback-gradient btn-block">Submit Feedback</a>
    </div>
</div>
@endsection
