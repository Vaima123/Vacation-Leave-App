@extends('layouts.app')

@section('content')
<div class="card shadow-sm mb-4">
    <div class="card-header bg-primary text-white">
        <h4 class="mb-0">Vice-Chancellor Approval for Leave Application (ID: {{ $leave->id }})</h4>
    </div>
    <div class="card-body">
        <!-- Display basic leave application details, HOD, and Dean statuses for context -->
        <p><strong>Applicant Name:</strong> {{ $leave->applicant_name }}</p>
        <p><strong>Leave Type:</strong> {{ $leave->leave_type ?? 'N/A' }}</p> {{-- NEW --}}
        <p><strong>Commencement Date:</strong> {{ $leave->commencement_date ? $leave->commencement_date->format('Y-m-d') : 'N/A' }}</p>
        <p><strong>Completion Date:</strong> {{ $leave->completion_date ? $leave->completion_date->format('Y-m-d') : 'N/A' }}</p>
        <p><strong>HOD Status:</strong> <span class="badge {{ $leave->hod_status == 'recommended' ? 'bg-success' : ($leave->hod_status == 'not recommended' ? 'bg-danger' : ($leave->hod_status == 'skipped' ? 'bg-info' : 'bg-warning')) }}">{{ ucfirst(str_replace('_', ' ', $leave->hod_status)) }}</span></p>
        <p><strong>HOD Remarks:</strong> {{ $leave->hod_remarks ?? 'N/A' }}</p>
        <p><strong>Dean Status:</strong> <span class="badge {{ $leave->dean_status == 'recommended' ? 'bg-success' : ($leave->dean_status == 'not recommended' ? 'bg-danger' : ($leave->dean_status == 'skipped' ? 'bg-info' : 'bg-warning')) }}">{{ ucfirst(str_replace('_', ' ', $leave->dean_status)) }}</span></p>
        <p><strong>Dean Remarks:</strong> {{ $leave->dean_remarks ?? 'N/A' }}</p>
        <hr>

        <!-- VC Approval Form -->
        <form action="{{ route('leaves.vc_approve', $leave->id) }}" method="POST">
            @csrf <!-- CSRF token for security -->
            <div class="mb-3">
                <label class="form-label d-block">Recommendation / Approval of the Vice-Chancellor <span class="text-danger">*</span></label>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="vc_status" id="vc_approved" value="approved" {{ old('vc_status', $leave->vc_status) == 'approved' ? 'checked' : '' }} required>
                    <label class="form-check-label" for="vc_approved">Approved</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="vc_status" id="vc_not_approved" value="not approved" {{ old('vc_status', $leave->vc_status) == 'not approved' ? 'checked' : '' }} required>
                    <label class="form-check-label" for="vc_not_approved">Not Approved</label>
                </div>
                @error('vc_status')<div class="text-danger">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label for="vc_remarks" class="form-label">Any other remarks (Required): <span class="text-danger">*</span></label>
                <textarea class="form-control" id="vc_remarks" name="vc_remarks" rows="3" required>{{ old('vc_remarks', $leave->vc_remarks) }}</textarea>
                @error('vc_remarks')<div class="text-danger">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label for="vc_signature_name" class="form-label">Signature of the Vice-Chancellor (Name) <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="vc_signature_name" name="vc_signature_name" value="{{ old('vc_signature_name', $leave->vc_signature_name) }}" required>
                @error('vc_signature_name')<div class="text-danger">{{ $message }}</div>@enderror
            </div>

            <!-- Submit and Cancel Buttons -->
            <button type="submit" class="btn btn-primary">Submit VC Approval</button>
            <a href="{{ route('leaves.show', $leave->id) }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection