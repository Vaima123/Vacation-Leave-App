@extends('layouts.app')

@section('content')
<div class="card shadow-sm mb-4">
    <div class="card-header bg-primary text-white">
        <h4 class="mb-0">Dean Approval for Leave Application (ID: {{ $leave->id }})</h4>
    </div>
    <div class="card-body">
        <!-- Display basic leave application details and HOD status for context -->
        <p><strong>Applicant Name:</strong> {{ $leave->applicant_name }}</p>
        <p><strong>Leave Type:</strong> {{ $leave->leave_type ?? 'N/A' }}</p> {{-- NEW --}}
        <p><strong>Commencement Date:</strong> {{ $leave->commencement_date ? $leave->commencement_date->format('Y-m-d') : 'N/A' }}</p>
        <p><strong>Completion Date:</strong> {{ $leave->completion_date ? $leave->completion_date->format('Y-m-d') : 'N/A' }}</p>
        <p><strong>HOD Status:</strong> <span class="badge {{ $leave->hod_status == 'recommended' ? 'bg-success' : ($leave->hod_status == 'not recommended' ? 'bg-danger' : ($leave->hod_status == 'skipped' ? 'bg-info' : 'bg-warning')) }}">{{ ucfirst(str_replace('_', ' ', $leave->hod_status)) }}</span></p>
        <p><strong>HOD Remarks:</strong> {{ $leave->hod_remarks ?? 'N/A' }}</p>
        <hr>

        <!-- Dean Approval Form -->
        <form action="{{ route('leaves.dean_approve', $leave->id) }}" method="POST">
            @csrf <!-- CSRF token for security -->
            <div class="mb-3">
                <label class="form-label d-block">Recommendation of the Dean of the Faculty <span class="text-danger">*</span></label>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="dean_status" id="dean_recommended" value="recommended" {{ old('dean_status', $leave->dean_status) == 'recommended' ? 'checked' : '' }} required>
                    <label class="form-check-label" for="dean_recommended">Recommended</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="dean_status" id="dean_not_recommended" value="not recommended" {{ old('dean_status', $leave->dean_status) == 'not recommended' ? 'checked' : '' }} required>
                    <label class="form-check-label" for="dean_not_recommended">Not Recommended</label>
                </div>
                @error('dean_status')<div class="text-danger">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label for="dean_remarks" class="form-label">If not recommended please give reasons (Required) <span class="text-danger">*</span></label>
                <textarea class="form-control" id="dean_remarks" name="dean_remarks" rows="3" required>{{ old('dean_remarks', $leave->dean_remarks) }}</textarea>
                @error('dean_remarks')<div class="text-danger">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label for="dean_signature_name" class="form-label">Signature of the Dean (Name) <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="dean_signature_name" name="dean_signature_name" value="{{ old('dean_signature_name', $leave->dean_signature_name) }}" required>
                @error('dean_signature_name')<div class="text-danger">{{ $message }}</div>@enderror
            </div>

            <!-- Submit and Cancel Buttons -->
            <button type="submit" class="btn btn-primary">Submit Dean Approval</button>
            <a href="{{ route('leaves.show', $leave->id) }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection