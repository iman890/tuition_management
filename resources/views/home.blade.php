@extends('layouts.staff-dark')

@section('title', 'Staff Home - QuickSmart')

@section('content')
<div class="view-student-wrapper">
    <div class="view-student-card staff-home-card">
        <h1 class="view-student-title">Staff Dashboard</h1>
        <hr class="view-student-divider">
        <p class="form-card-subtitle" style="text-align:center;margin-bottom:1.5rem">Welcome back! Manage students and review feedback from here.</p>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number">{{ $studentCount }}</div>
                <div class="stat-label">Total Students</div>
            </div>
            <div class="stat-card teal">
                <div class="stat-number">{{ $feedbackCount }}</div>
                <div class="stat-label">Feedback Received</div>
            </div>
        </div>

        <div class="staff-home-actions">
            <a href="{{ route('students.create') }}" class="btn-staff-home">+ Add New Student</a>
            <a href="{{ route('students.index') }}" class="btn-staff-home">View All Students</a>
            <a href="{{ route('feedback.review') }}" class="btn-staff-home">Review Feedback</a>
        </div>
    </div>
</div>
@endsection
