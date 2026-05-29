@extends('layouts.staff-dark')

@section('title', 'View Student - QuickSmart')

@section('content')
<div class="view-student-wrapper">
    <div class="view-student-card">
        <h1 class="view-student-title">View Student</h1>
        <hr class="view-student-divider">

        <form action="{{ route('students.search') }}" method="GET" class="view-search-form">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search by student name" class="view-search-input">
            <button type="submit" class="btn btn-search">Search</button>
            @if(request('q'))
                <a href="{{ route('students.index') }}" class="btn btn-search-clear">Clear</a>
            @endif
        </form>

        <a href="{{ route('students.create') }}" class="btn btn-add-student">+ Add Student</a>

        <div class="view-table-wrapper">
            <table class="view-student-table">
                <thead>
                    <tr>
                        <th>Full Name</th>
                        <th>Class Level</th>
                        <th>School</th>
                        <th>Student's I/C</th>
                        <th>Contact</th>
                        <th>Subject</th>
                        <th>Total Fee (RM)</th>
                        <th>Payment Status</th>
                        <th>Payment Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $student)
                    <tr>
                        <td>{{ $student->name }}</td>
                        <td>{{ $student->classlevel }}</td>
                        <td>{{ $student->school }}</td>
                        <td>{{ $student->ic }}</td>
                        <td>{{ $student->contact }}</td>
                        <td>{{ $student->subject }}</td>
                        <td>RM {{ number_format($student->fee, 2) }}</td>
                        <td>
                            @php
                                $statusClass = match(strtoupper($student->paymentstatus)) {
                                    'PAID' => 'status-paid',
                                    'PENDING' => 'status-pending',
                                    default => 'status-unpaid',
                                };
                            @endphp
                            <span class="payment-status {{ $statusClass }}">{{ strtoupper($student->paymentstatus) }}</span>
                        </td>
                        <td>{{ $student->paymentdate ? $student->paymentdate->format('d/m/Y') : '-' }}</td>
                        <td class="action-cell">
                            <div class="action-buttons">
                                <a href="{{ route('students.edit', $student->id) }}" class="btn-update">Update</a>
                                <form action="{{ route('students.destroy', $student->id) }}" method="POST" class="action-delete-form"
                                      onsubmit="return confirm('Delete this student?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="empty-row">No students found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
