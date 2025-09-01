@extends('layouts.app')

@section('content')
<div class="card shadow-sm mb-4">
    <div class="card-header bg-primary text-white">
        <h4 class="mb-0">MA Final Review & Acknowledgement for Leave Application (ID: {{ $leave->id }})</h4>
    </div>
    <div class="card-body">
        <!-- Display key details and final VC decision -->
        <p><strong>Applicant Name:</strong> {{ $leave->applicant_name }}</p>
        <p><strong>Commencement Date:</strong> {{ $leave->commencement_date ? $leave->commencement_date->format('Y-m-d') : 'N/A' }}</p>
        <p><strong>Completion Date:</strong> {{ $leave->completion_date ? $leave->completion_date->format('Y-m-d') : 'N/A' }}</p>
        <p><strong>Final VC Status:</strong> <span class="badge {{ $leave->vc_status == 'approved' ? 'bg-success' : 'bg-danger' }}">{{ ucfirst($leave->vc_status) }}</span></p>
        <p><strong>VC Remarks:</strong> {{ $leave->vc_remarks ?? 'N/A' }}</p>
        <hr>

        <form action="{{ route('leaves.ma_final_review_acknowledge', $leave->id) }}" method="POST">
            @csrf <!-- CSRF token for security -->
            <div class="mb-3">
                <label for="leave_type" class="form-label">Leave Type <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="leave_type" name="leave_type" value="{{ old('leave_type', $leave->leave_type) }}" required>
                @error('leave_type')<div class="text-danger">{{ $message }}</div>@enderror
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="duration_months" class="form-label">Duration (Months)</label>
                    <input type="number" class="form-control" id="duration_months" name="duration_months" value="{{ old('duration_months', $leave->duration_months) }}">
                </div>
                <div class="col-md-6">
                    <label for="duration_days" class="form-label">Duration (Days)</label>
                    <input type="number" class="form-control" id="duration_days" name="duration_days" value="{{ old('duration_days', $leave->duration_days) }}">
                </div>
            </div>
            <div class="mb-3">
                <label for="ma_final_review_remarks" class="form-label">MA Final Review Remarks (Optional)</label>
                <textarea class="form-control" id="ma_final_review_remarks" name="ma_final_review_remarks" rows="3">{{ old('ma_final_review_remarks', $leave->ma_final_review_remarks) }}</textarea>
            </div>

            <!-- Submit and Cancel Buttons -->
            <button type="submit" class="btn btn-primary">Acknowledge & Finalize Decision</button>
            <a href="{{ route('leaves.ma_final_review_index') }}" class="btn btn-secondary">Back to Final Review List</a>
        </form>
    </div>
</div>
@endsection