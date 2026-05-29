{{-- Shared fields for create and edit student forms --}}
@php
    $student = $student ?? null;
@endphp

<div class="form-group form-group-staff">
    <label for="name">Full Name</label>
    <input type="text" name="name" id="name" value="{{ old('name', $student?->name) }}" required placeholder="Enter full name">
</div>

<div class="form-row">
    <div class="form-group form-group-staff">
        <label for="classlevel">Class Level</label>
        <select name="classlevel" id="classlevel" required>
            <option value="">Choose Class Level</option>
            @foreach($classLevels as $level)
                <option value="{{ $level }}" @selected(old('classlevel', $student?->classlevel) == $level)>{{ $level }}</option>
            @endforeach
        </select>
    </div>
    <div class="form-group form-group-staff">
        <label for="school">School</label>
        <input type="text" name="school" id="school" value="{{ old('school', $student?->school) }}" required placeholder="Enter school name">
    </div>
</div>

<div class="form-row">
    <div class="form-group form-group-staff">
        <label for="ic">Student I/C No</label>
        <input type="text" name="ic" id="ic" value="{{ old('ic', $student?->ic) }}" required maxlength="20" placeholder="Enter I/C No">
    </div>
    <div class="form-group form-group-staff">
        <label for="contact">Contact No</label>
        <input type="text" name="contact" id="contact" value="{{ old('contact', $student?->contact) }}" required placeholder="Enter contact number">
    </div>
</div>

<div class="form-group form-group-staff">
    <label for="subject">Subject</label>
    <select name="subject" id="subject" required>
        <option value="">Choose Subject</option>
        @foreach($subjects as $subj)
            <option value="{{ $subj }}" @selected(old('subject', $student?->subject) == $subj)>{{ $subj }}</option>
        @endforeach
    </select>
</div>

<div class="form-row">
    <div class="form-group form-group-staff">
        <label for="fee">Total Fee (RM)</label>
        <input type="number" name="fee" id="fee" step="0.01" min="0" value="{{ old('fee', $student?->fee) }}" required placeholder="0.00">
    </div>
    <div class="form-group form-group-staff">
        <label for="paymentstatus">Payment Status</label>
        <select name="paymentstatus" id="paymentstatus" required>
            <option value="">Status</option>
            @foreach($paymentStatuses as $status)
                <option value="{{ $status }}" @selected(old('paymentstatus', $student?->paymentstatus) == $status)>{{ $status }}</option>
            @endforeach
        </select>
    </div>
</div>

<div class="form-group form-group-staff">
    <label for="paymentdate">Payment Date</label>
    <input type="date" name="paymentdate" id="paymentdate" value="{{ old('paymentdate', $student?->paymentdate?->format('Y-m-d')) }}">
</div>
