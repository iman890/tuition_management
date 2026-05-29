@extends('layouts.staff-dark')

@section('title', 'Add Student - QuickSmart')

@section('content')
<div class="form-page-wrapper">
    <div class="student-form-card">
        <div class="form-card-icon">🎓</div>
        <h1 class="form-card-title">Add New Student</h1>
        <p class="form-card-subtitle">Fill in the student details below.</p>

        <form action="{{ route('students.store') }}" method="POST" id="studentForm" novalidate class="student-form">
            @csrf
            @include('students._form')

            <div class="form-checkbox">
                <input type="checkbox" id="confirmCheck" required>
                <label for="confirmCheck">
                    I confirm that the student information provided is complete and accurate,
                    and I agree to the <a href="#">terms, conditions and policies</a>
                </label>
            </div>

            <button type="submit" class="btn-submit-blue">Submit</button>
        </form>

        <a href="{{ route('students.index') }}" class="back-link">← Back to Student List</a>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('studentForm').addEventListener('submit', function(e) {
    const fee = document.getElementById('fee').value;
    const checked = document.getElementById('confirmCheck').checked;
    if (fee === '' || isNaN(fee) || parseFloat(fee) < 0) {
        e.preventDefault();
        alert('Please enter a valid fee amount.');
        return;
    }
    if (!checked) {
        e.preventDefault();
        alert('Please confirm the student information before submitting.');
    }
});
</script>
@endpush
