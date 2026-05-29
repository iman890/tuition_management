@extends('layouts.guest')

@section('title', 'Sign Up - QuickSmart')
@section('body_class', 'page-signup')

@section('content')
<div class="auth-wrapper">
    <div class="auth-card-modern">
        <h1 class="auth-heading">Create Your Account</h1>
        <p class="auth-subheading">Sign up to get started!</p>

        <form action="{{ route('signup.store') }}" method="POST" id="signupForm" novalidate class="auth-form">
            @csrf

            <div class="form-group form-group-purple">
                <label for="ic">Student's I/C No</label>
                <input type="text" name="ic" id="ic" value="{{ old('ic') }}" required
                       placeholder="Enter I/C No" maxlength="20">
            </div>

            <div class="form-group form-group-purple">
                <label for="email">Email Address</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required
                       placeholder="Enter your email">
            </div>

            <div class="form-group form-group-purple">
                <label for="role">Sign up As:</label>
                <select name="role" id="role" required>
                    <option value="">-- Select Role --</option>
                    <option value="student" {{ old('role') == 'student' ? 'selected' : '' }}>Student</option>
                    <option value="staff" {{ old('role') == 'staff' ? 'selected' : '' }}>Staff</option>
                </select>
            </div>

            <div class="form-group form-group-purple">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" required minlength="6"
                       placeholder="Create a password">
            </div>

            <div class="form-group form-group-purple">
                <label for="password_confirmation">Confirm Password</label>
                <input type="password" name="password_confirmation" id="password_confirmation" required minlength="6"
                       placeholder="Confirm your password">
            </div>

            <button type="submit" class="btn btn-gradient btn-block">Register</button>
        </form>

        <p class="auth-footer-link">
            Already have an account? <a href="{{ route('login') }}">Sign In</a>
        </p>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('signupForm').addEventListener('submit', function(e) {
    const pw = document.getElementById('password').value;
    const confirm = document.getElementById('password_confirmation').value;
    if (pw !== confirm) {
        e.preventDefault();
        alert('Password and confirmation do not match.');
    }
});
</script>
@endpush
