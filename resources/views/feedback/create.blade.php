@extends('layouts.student-dark')

@section('title', 'Submit Feedback - QuickSmart')

@section('content')
<div class="feedback-page-wrapper">
    <div class="feedback-card">
        <h1 class="feedback-title">Submit Feedback</h1>
        <p class="feedback-subtitle">We value your thoughts!</p>

        <form action="{{ route('feedback.store') }}" method="POST" id="feedbackForm" novalidate class="feedback-form">
            @csrf

            <div class="form-group form-group-feedback">
                <label for="name">Name</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required
                       placeholder="Enter your name">
            </div>

            <div class="form-group form-group-feedback">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email', $email) }}" required
                       placeholder="Enter your email">
            </div>

            <div class="form-group form-group-feedback">
                <label for="message">Message</label>
                <textarea name="message" id="message" required minlength="10"
                          placeholder="Write your message here...">{{ old('message') }}</textarea>
            </div>

            <button type="submit" class="btn btn-feedback-gradient btn-block">Submit Feedback</button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('feedbackForm').addEventListener('submit', function(e) {
    const msg = document.getElementById('message').value.trim();
    if (msg.length < 10) {
        e.preventDefault();
        alert('Feedback message must be at least 10 characters.');
    }
});
</script>
@endpush
