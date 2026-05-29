@extends('layouts.staff-dark')

@section('title', 'Edit Student - QuickSmart')

@section('content')
<div class="form-page-wrapper">
    <div class="student-form-card">
        <div class="form-card-icon">🎓</div>
        <h1 class="form-card-title">Update Student</h1>
        <p class="form-card-subtitle">Edit information for {{ $student->name }}</p>

        <form action="{{ route('students.update', $student->id) }}" method="POST" id="studentForm" novalidate class="student-form">
            @csrf
            @method('PUT')
            @include('students._form')

            <button type="submit" class="btn-submit-blue">Update</button>
        </form>

        <a href="{{ route('students.index') }}" class="back-link">← Back to Student List</a>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('studentForm').addEventListener('submit', function(e) {
    const fee = document.getElementById('fee').value;
    if (fee === '' || isNaN(fee) || parseFloat(fee) < 0) {
        e.preventDefault();
        alert('Please enter a valid fee amount.');
    }
});
</script>
@endpush
