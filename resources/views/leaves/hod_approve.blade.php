@extends('layouts.app')

@section('content')
<div class="card shadow-sm mb-4">
    <div class="card-header bg-primary text-white">
        <h4 class="mb-0">HOD Approval for Leave Application (ID: {{ $leave->id }})</h4>
    </div>
    <div class="card-body">
        <!-- Display basic leave application details for context -->
        <p><strong>Applicant Name:</strong> {{ $leave->applicant_name }}</p>
        <p><strong>Leave Type:</strong> {{ $leave->leave_type ?? 'N/A' }}</p> {{-- NEW --}}
        <p><strong>Commencement Date:</strong> {{ $leave->commencement_date ? $leave->commencement_date->format('Y-m-d') : 'N/A' }}</p>
        <p><strong>Completion Date:</strong> {{ $leave->completion_date ? $leave->completion_date->format('Y-m-d') : 'N/A' }}</p>
        <hr>

        <!-- HOD Approval Form -->
        <form action="{{ route('leaves.hod_approve', $leave->id) }}" method="POST">
            @csrf <!-- CSRF token for security -->
            <div class="mb-3">
                <label class="form-label d-block">Recommendation of the Head of the Department <span class="text-danger">*</span></label>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="hod_status" id="hod_recommended" value="recommended" {{ old('hod_status', $leave->hod_status) == 'recommended' ? 'checked' : '' }} required>
                    <label class="form-check-label" for="hod_recommended">Recommended</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="hod_status" id="hod_not_recommended" value="not recommended" {{ old('hod_status', $leave->hod_status) == 'not recommended' ? 'checked' : '' }} required>
                    <label class="form-check-label" for="hod_not_recommended">Not Recommended</label>
                </div>
                @error('hod_status')<div class="text-danger">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label for="hod_remarks" class="form-label">Any other remarks / Reasons (Required) <span class="text-danger">*</span></label>
                <textarea class="form-control" id="hod_remarks" name="hod_remarks" rows="3" required>{{ old('hod_remarks', $leave->hod_remarks) }}</textarea>
                @error('hod_remarks')<div class="text-danger">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label for="hod_signature_name" class="form-label">Signature of the Head of the Department (Name) <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="hod_signature_name" name="hod_signature_name" value="{{ old('hod_signature_name', $leave->hod_signature_name) }}" required>
                @error('hod_signature_name')<div class="text-danger">{{ $message }}</div>@enderror
            </div>

            <!-- Submit and Cancel Buttons -->
            <button type="submit" class="btn btn-primary">Submit HOD Approval</button>
            <a href="{{ route('leaves.show', $leave->id) }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection