@extends('layouts.app')

@section('content')
<div class="card shadow-sm mb-4">
    <div class="card-header bg-primary text-white">
        <h4 class="mb-0">MA Initial Review for Leave Application (ID: {{ $leave->id }})</h4>
    </div>
    <div class="card-body">
        <!-- Display basic leave application details for context -->
        <p><strong>Applicant Name:</strong> {{ $leave->applicant_name }}</p>
        <p><strong>Leave Type:</strong> {{ $leave->leave_type ?? 'N/A' }}</p> {{-- NEW --}}
        <p><strong>Commencement Date:</strong> {{ $leave->commencement_date ? $leave->commencement_date->format('Y-m-d') : 'N/A' }}</p>
        <p><strong>Completion Date:</strong> {{ $leave->completion_date ? $leave->completion_date->format('Y-m-d') : 'N/A' }}</p>
        <hr>

        <!-- MA Initial Review Form -->
        <form action="{{ route('leaves.ma_approve', $leave->id) }}" method="POST">
            @csrf <!-- CSRF token for security -->
            <div class="mb-3">
                <label class="form-label d-block">MA Review Status <span class="text-danger">*</span></label>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="ma_status" id="ma_reviewed" value="reviewed" {{ old('ma_status', $leave->ma_status) == 'reviewed' ? 'checked' : '' }} required>
                    <label class="form-check-label" for="ma_reviewed">Reviewed (Forward to next approver)</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="ma_status" id="ma_rejected_by_ma" value="rejected_by_ma" {{ old('ma_status', $leave->ma_status) == 'rejected_by_ma' ? 'checked' : '' }} required>
                    <label class="form-check-label" for="ma_rejected_by_ma">Rejected (Send back for edit)</label>
                </div>
                @error('ma_status')<div class="text-danger">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label for="ma_remarks" class="form-label">Remarks (Required) <span class="text-danger">*</span></label>
                <textarea class="form-control" id="ma_remarks" name="ma_remarks" rows="3" required>{{ old('ma_remarks', $leave->ma_remarks) }}</textarea>
                @error('ma_remarks')<div class="text-danger">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label for="ma_signature_name" class="form-label">Signature of MA (Name) <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="ma_signature_name" name="ma_signature_name" value="{{ old('ma_signature_name', $leave->ma_signature_name) }}" required>
                @error('ma_signature_name')<div class="text-danger">{{ $message }}</div>@enderror
            </div>

            <!-- Submit and Cancel Buttons -->
            <button type="submit" class="btn btn-primary">Submit MA Review</button>
            <a href="{{ route('leaves.show', $leave->id) }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection