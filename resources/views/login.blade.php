@extends('layouts.guest')

@section('title', 'Sign In - QuickSmart')
@section('body_class', 'page-login')

@section('content')
<div class="auth-wrapper">
    <div class="auth-card-modern auth-card-login">
        <h1 class="auth-heading auth-heading-login">Sign In</h1>
        <hr class="auth-divider">

        <form action="{{ route('login.store') }}" method="POST" id="loginForm" novalidate class="auth-form"
              autocomplete="off">
            @csrf

            <div class="form-group form-group-login">
                <label for="quicksmart_email">Email</label>
                <input type="email" name="email" id="quicksmart_email" value="{{ old('email') }}" required
                       placeholder="Enter your email" autocomplete="off" autocapitalize="off" spellcheck="false">
            </div>

            <div class="form-group form-group-login">
                <label for="quicksmart_password">Password</label>
                <input type="password" name="password" id="quicksmart_password" required
                       placeholder="Enter password" autocomplete="new-password">
            </div>

            <button type="submit" class="btn btn-purple btn-block">Log In</button>
        </form>

        <p class="auth-footer-link auth-footer-login">
            Don't have an account? <a href="{{ route('signup') }}">Register here</a>
        </p>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('loginForm').addEventListener('submit', function(e) {
    const email = document.getElementById('quicksmart_email').value.trim();
    const password = document.getElementById('quicksmart_password').value;
    if (!email || !password) {
        e.preventDefault();
        alert('Please enter both email and password.');
    }
});
</script>
@endpush
