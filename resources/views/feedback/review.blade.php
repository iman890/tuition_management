@extends('layouts.staff-dark')

@section('title', 'Review Feedback - QuickSmart')

@section('content')
<div class="view-student-wrapper">
    <div class="view-student-card">
        <h1 class="view-student-title">Review Feedback</h1>
        <hr class="view-student-divider">
        <p class="form-card-subtitle" style="text-align:center;margin-bottom:1rem">Feedback submitted by students</p>

        <div class="view-table-wrapper">
            <table class="view-student-table">
                <thead>
                    <tr>
                        <th>Number</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Message</th>
                        <th>Submitted</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($feedbacks as $index => $feedback)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $feedback->name }}</td>
                        <td>{{ $feedback->email }}</td>
                        <td>{{ Str::limit($feedback->message, 80) }}</td>
                        <td>{{ $feedback->created_at->format('d/m/Y H:i') }}</td>
                        <td class="action-cell">
                            <form action="{{ route('feedback.destroy', $feedback->id) }}" method="POST" class="inline-form"
                                  onsubmit="return confirm('Delete this feedback?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-delete">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="empty-row">No feedback submitted yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <a href="{{ route('home') }}" class="back-link" style="display:inline-block;margin-top:1rem">← Back to Home</a>
    </div>
</div>
@endsection
