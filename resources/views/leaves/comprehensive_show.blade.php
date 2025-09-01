@extends('layouts.public')

@section('title', 'Comprehensive Leave Application Details')

@section('content')
<div class="container-fluid mt-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="mb-0">
                                <i class="bi bi-file-text"></i> Leave Application Details
                            </h2>
                            <p class="mb-0">Reference: {{ $leaveApplication->reference_number ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <a href="{{ url()->previous() }}" class="btn btn-light">
                                <i class="bi bi-arrow-left"></i> Back
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Main Content -->
        <div class="col-md-8">
            <!-- Personal Details Section -->
            <div class="card mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-person"></i> Personal Details
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Employee ID:</strong></td>
                                    <td>{{ $leaveApplication->employee_no ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Name:</strong></td>
                                    <td>{{ $leaveApplication->employee->full_name ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Designation:</strong></td>
                                    <td>
                                        @if($leaveApplication->employee && $leaveApplication->employee->designation)
                                            {{ $leaveApplication->employee->designation->designation_name ?? 'N/A' }}
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Department:</strong></td>
                                    <td>
                                        @if($leaveApplication->department)
                                            {{ $leaveApplication->department->department_name ?? 'N/A' }}
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Faculty:</strong></td>
                                    <td>
                                        @if($leaveApplication->faculty)
                                            {{ $leaveApplication->faculty->faculty_name ?? 'N/A' }}
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Mobile:</strong></td>
                                    <td>{{ $leaveApplication->employee->mobile_no ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Email:</strong></td>
                                    <td>{{ $leaveApplication->employee->email ?? 'N/A' }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Requested Details Section -->
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-calendar3"></i> Requested Details
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Leave Type:</strong></td>
                                    <td>{{ $leaveApplication->leave_type ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Within Vacation:</strong></td>
                                    <td>
                                        @if($leaveApplication->falls_within_vacation_period !== null)
                                            <span class="badge {{ $leaveApplication->falls_within_vacation_period ? 'bg-success' : 'bg-warning' }}">
                                                {{ $leaveApplication->falls_within_vacation_period ? 'Yes' : 'No' }}
                                            </span>
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Commencement:</strong></td>
                                    <td>
                                        @if($leaveApplication->commencement_date)
                                            {{ \Carbon\Carbon::parse($leaveApplication->commencement_date)->format('Y-m-d') }}
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Completion:</strong></td>
                                    <td>
                                        @if($leaveApplication->completion_date)
                                            {{ \Carbon\Carbon::parse($leaveApplication->completion_date)->format('Y-m-d') }}
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Submitted:</strong></td>
                                    <td>
                                        @if($leaveApplication->created_at)
                                            {{ \Carbon\Carbon::parse($leaveApplication->created_at)->format('Y-m-d H:i') }}
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Duration:</strong></td>
                                    <td>
                                        @if($leaveApplication->commencement_date && $leaveApplication->completion_date)
                                            @php
                                                $start = \Carbon\Carbon::parse($leaveApplication->commencement_date);
                                                $end = \Carbon\Carbon::parse($leaveApplication->completion_date);
                                                $duration = $start->diffInDays($end) + 1;
                                            @endphp
                                            <span class="badge bg-info">{{ $duration }} days</span>
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    
                    @if($leaveApplication->purpose_remarks)
                    <div class="mt-3">
                        <strong>Purpose/Remarks:</strong>
                        <div class="mt-2 p-3 bg-light rounded">
                            {{ $leaveApplication->purpose_remarks }}
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Overseas Travel Declaration Section -->
            <div class="card mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-globe"></i> Overseas Travel Declaration
                    </h5>
                </div>
                <div class="card-body">
                    @if($leaveApplication->travels && $leaveApplication->travels->count() > 0)
                        @php
                            $firstTravel = $leaveApplication->travels->first();
                            $overseasInstruction = $firstTravel->overseas_travel_instruction ?? 'If the above Vacation Leave is to be spent overseas, please provide details';
                        @endphp
                        <div class="alert alert-info mb-3">
                            <strong><i class="bi bi-info-circle"></i> {{ $overseasInstruction }}</strong>
                        </div>
                    @endif
                    
                    @if($leaveApplication->travels && $leaveApplication->travels->count() > 0)
                        <div class="alert alert-success">
                            <strong><i class="bi bi-check-circle"></i> Overseas travel has been declared for this leave application</strong>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead class="table-info">
                                    <tr>
                                        <th><i class="bi bi-flag"></i> Country</th>
                                        <th><i class="bi bi-calendar-plus"></i> From Date & Time</th>
                                        <th><i class="bi bi-calendar-minus"></i> To Date & Time</th>
                                        <th><i class="bi bi-clock"></i> Duration</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($leaveApplication->travels as $travel)
                                    <tr>
                                        <td>
                                            <strong>{{ $travel->country }}</strong>
                                            @if($travel->country)
                                                <br><small class="text-muted">Country Code: {{ $travel->country }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            <strong>{{ \Carbon\Carbon::parse($travel->from_date)->format('M d, Y') }}</strong>
                                            <br><small class="text-muted">{{ \Carbon\Carbon::parse($travel->from_date)->format('H:i') }}</small>
                                        </td>
                                        <td>
                                            <strong>{{ \Carbon\Carbon::parse($travel->to_date)->format('M d, Y') }}</strong>
                                            <br><small class="text-muted">{{ \Carbon\Carbon::parse($travel->to_date)->format('H:i') }}</small>
                                        </td>
                                        <td>
                                            @php
                                                $from = \Carbon\Carbon::parse($travel->from_date);
                                                $to = \Carbon\Carbon::parse($travel->to_date);
                                                $duration = $from->diffInDays($to) + 1;
                                            @endphp
                                            <span class="badge bg-primary fs-6">{{ $duration }} days</span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Travel Summary -->
                        <div class="row mt-3">
                            <div class="col-md-4">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <h6 class="card-title text-muted">Total Destinations</h6>
                                        <h3 class="text-primary">{{ $leaveApplication->travels->count() }}</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <h6 class="card-title text-muted">Total Travel Days</h6>
                                        <h3 class="text-success">
                                            @php
                                                $totalTravelDays = $leaveApplication->travels->sum(function($travel) {
                                                    $from = \Carbon\Carbon::parse($travel->from_date);
                                                    $to = \Carbon\Carbon::parse($travel->to_date);
                                                    return $from->diffInDays($to) + 1;
                                                });
                                            @endphp
                                            {{ $totalTravelDays }}
                                        </h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <h6 class="card-title text-muted">Leave Duration</h6>
                                        <h3 class="text-info">
                                            @php
                                                $leaveDays = 0;
                                                if($leaveApplication->commencement_date && $leaveApplication->completion_date) {
                                                    $start = \Carbon\Carbon::parse($leaveApplication->commencement_date);
                                                    $end = \Carbon\Carbon::parse($leaveApplication->completion_date);
                                                    $leaveDays = $start->diffInDays($end) + 1;
                                                }
                                            @endphp
                                            {{ $leaveDays }} days
                                        </h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="alert alert-secondary">
                            <strong><i class="bi bi-check-circle"></i> No overseas travel declared for this leave application.</strong>
                            <br>
                            <small class="text-muted">The employee has not indicated any overseas travel plans for this vacation leave.</small>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Previous Vacation Leave Records Section -->
            <div class="card mb-4">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-calendar-check"></i> Record of Previous VC-Approved Vacation Leave (Current Academic Year)
                    </h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-info mb-3">
                        <small><i class="bi bi-info-circle"></i> <strong>Note:</strong> This section displays only vacation leaves that have been approved by the Vice Chancellor (VC) during the current academic year.</small>
                    </div>
                    
                    @php
                        $currentYear = date('Y');
                        $academicYearStart = $currentYear . '-01-01';
                        $academicYearEnd = $currentYear . '-12-31';
                        
                        // Get previous vacation leaves for the same employee in current academic year (only VC approved)
                        $previousLeaves = \App\Models\VacationLeave::where('employee_no', $leaveApplication->employee_no)
                            ->where('id', '!=', $leaveApplication->id)
                            ->where('leave_type', 'Vacation Leave')
                            ->where('status', 'submitted')
                            ->where('process_state', 'vc_approve')
                            ->whereBetween('commencement_date', [$academicYearStart, $academicYearEnd])
                            ->orderBy('commencement_date', 'desc')
                            ->get();
                    @endphp

                    @if($previousLeaves->count() > 0)
                        <div class="alert alert-warning">
                            <strong><i class="bi bi-exclamation-triangle"></i> Previous VC-approved vacation leave records found for the current academic year ({{ $currentYear }})</strong>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Reference</th>
                                        <th>Commencement</th>
                                        <th>Completion</th>
                                        <th>Duration</th>
                                        <th>Status</th>
                                        <th>Process State</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($previousLeaves as $prevLeave)
                                    <tr>
                                        <td>
                                            <strong>{{ $prevLeave->reference_number }}</strong>
                                        </td>
                                        <td>{{ \Carbon\Carbon::parse($prevLeave->commencement_date)->format('M d, Y') }}</td>
                                        <td>{{ \Carbon\Carbon::parse($prevLeave->completion_date)->format('M d, Y') }}</td>
                                        <td>
                                            @php
                                                $start = \Carbon\Carbon::parse($prevLeave->commencement_date);
                                                $end = \Carbon\Carbon::parse($prevLeave->completion_date);
                                                $duration = $start->diffInDays($end) + 1;
                                            @endphp
                                            <span class="badge bg-info">{{ $duration }} days</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $prevLeave->status === 'submitted' ? 'success' : 'warning' }}">
                                                {{ ucfirst($prevLeave->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary">
                                                {{ ucfirst(str_replace('_', ' ', $prevLeave->process_state)) }}
                                            </span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Summary Statistics -->
                        <div class="row mt-3">
                            <div class="col-md-4">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <h6 class="card-title text-muted">Total Previous Leaves</h6>
                                        <h3 class="text-primary">{{ $previousLeaves->count() }}</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <h6 class="card-title text-muted">Total Days Taken</h6>
                                        <h3 class="text-success">
                                            @php
                                                $totalDays = $previousLeaves->sum(function($leave) {
                                                    $start = \Carbon\Carbon::parse($leave->commencement_date);
                                                    $end = \Carbon\Carbon::parse($leave->completion_date);
                                                    return $start->diffInDays($end) + 1;
                                                });
                                            @endphp
                                            {{ $totalDays }}
                                        </h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <h6 class="card-title text-muted">Current Application</h6>
                                        <h3 class="text-info">
                                            @php
                                                $currentDays = 0;
                                                if($leaveApplication->commencement_date && $leaveApplication->completion_date) {
                                                    $start = \Carbon\Carbon::parse($leaveApplication->commencement_date);
                                                    $end = \Carbon\Carbon::parse($leaveApplication->completion_date);
                                                    $currentDays = $start->diffInDays($end) + 1;
                                                }
                                            @endphp
                                            {{ $currentDays }} days
                                        </h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="alert alert-success">
                            <strong><i class="bi bi-check-circle"></i> No previous VC-approved vacation leave records found for the current academic year ({{ $currentYear }}).</strong>
                        </div>
                    @endif
                </div>
            </div>

            <!-- MA Comments Section (for rejected applications) -->
            @if($leaveApplication->process_state === 'returned_edit' && $leaveApplication->ma_comments)
            <div class="card mb-4">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-exclamation-triangle"></i> MA Rejection Comments
                    </h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-danger">
                        <div class="row">
                            <div class="col-md-8">
                                <strong><i class="bi bi-chat-dots"></i> Rejection Reason:</strong>
                                <div class="mt-2 p-3 bg-light rounded">
                                    {{ $leaveApplication->ma_comments }}
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-muted">
                                    <small>
                                        <i class="bi bi-clock"></i> Rejected on: {{ \Carbon\Carbon::parse($leaveApplication->ma_processed_at)->format('M d, Y H:i') }}
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> <strong>This application has been returned for editing. Please address the above comments and resubmit.</strong>
                    </div>
                </div>
            </div>
            @endif

            <!-- Document Previews Section -->
            <div class="card mb-4">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-file-earmark-pdf"></i> Document Previews
                    </h5>
                </div>
                <div class="card-body">
                    @if($leaveApplication->work_coverage_pdf)
                    <div class="mb-3">
                        <h6 class="text-success">
                            <i class="bi bi-check-circle"></i> Work Coverage Document
                        </h6>
                        <a href="{{ asset('storage/' . $leaveApplication->work_coverage_pdf) }}" 
                           target="_blank" 
                           class="btn btn-outline-success btn-sm w-100 mb-2">
                            <i class="bi bi-eye"></i> View Document
                        </a>
                        <!-- Auto-embed PDF for MA view -->
                        @if(request()->route()->getName() === 'ma.show')
                        <div class="mt-2">
                            <iframe src="{{ asset('storage/' . $leaveApplication->work_coverage_pdf) }}" 
                                    width="100%" height="300" 
                                    style="border: 1px solid #ddd; border-radius: 4px;"
                                    title="Work Coverage Document">
                            </iframe>
                        </div>
                        @endif
                    </div>
                    @else
                    <div class="mb-3">
                        <h6 class="text-muted">
                            <i class="bi bi-x-circle"></i> Work Coverage Document
                        </h6>
                        <span class="text-muted">Not uploaded</span>
                    </div>
                    @endif

                    @if($leaveApplication->vacation_period_pdf)
                    <div class="mb-3">
                        <h6 class="text-success">
                            <i class="bi bi-check-circle"></i> Academic Calendar Document
                        </h6>
                        <a href="{{ asset('storage/' . $leaveApplication->vacation_period_pdf) }}" 
                           target="_blank" 
                           class="btn btn-outline-success btn-sm w-100 mb-2">
                            <i class="bi bi-eye"></i> View Document
                        </a>
                        <!-- Auto-embed PDF for MA view -->
                        @if(request()->route()->getName() === 'ma.show')
                        <div class="mt-2">
                            <iframe src="{{ asset('storage/' . $leaveApplication->vacation_period_pdf) }}" 
                                    width="100%" height="300" 
                                    style="border: 1px solid #ddd; border-radius: 4px;"
                                    title="Academic Calendar Document">
                            </iframe>
                        </div>
                        @endif
                    </div>
                    @else
                    <div class="mb-3">
                        <h6 class="text-muted">
                            <i class="bi bi-x-circle"></i> Academic Calendar Document
                        </h6>
                        <span class="text-muted">Not uploaded</span>
                    </div>
                    @endif
                </div>
            </div>

            <!-- MA Actions Section -->
            @if(request()->route()->getName() === 'ma.show')
            <div class="card mb-4">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">
                        <i class="bi bi-gear"></i> MA Actions
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <button type="button" class="btn btn-success btn-lg w-100 mb-2" data-bs-toggle="modal" data-bs-target="#approveModal">
                                <i class="bi bi-check-circle"></i> Approve
                            </button>
                        </div>
                        <div class="col-md-4">
                            <button type="button" class="btn btn-danger btn-lg w-100 mb-2" data-bs-toggle="modal" data-bs-target="#rejectModal">
                                <i class="bi bi-x-circle"></i> Reject
                            </button>
                        </div>
                        <div class="col-md-4">
                            <button type="button" class="btn btn-warning btn-lg w-100 mb-2" data-bs-toggle="modal" data-bs-target="#editModal">
                                <i class="bi bi-pencil"></i> Edit
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="col-md-4">
            <!-- Application Status Section -->
            <div class="card mb-4">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-info-circle"></i> Application Status
                    </h5>
                </div>
                <div class="card-body">
                    <div class="mb-2">
                        <strong>Status:</strong>
                        <span class="badge bg-{{ $leaveApplication->status === 'submitted' ? 'success' : 'warning' }} ms-2">
                            {{ ucfirst($leaveApplication->status ?? 'draft') }}
                        </span>
                    </div>
                    <div class="mb-2">
                        <strong>Process State:</strong>
                        <span class="badge bg-info ms-2">
                            {{ ucfirst(str_replace('_', ' ', $leaveApplication->process_state ?? 'editing')) }}
                        </span>
                    </div>
                    @if($leaveApplication->submitted_at)
                    <div class="mb-2">
                        <strong>Submitted At:</strong>
                        <small class="text-muted d-block">
                            {{ \Carbon\Carbon::parse($leaveApplication->submitted_at)->format('M d, Y H:i') }}
                        </small>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Approve Modal -->
@if(request()->route()->getName() === 'ma.show')
<div class="modal fade" id="approveModal" tabindex="-1" aria-labelledby="approveModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="approveModalLabel">
                    <i class="bi bi-check-circle"></i> Approve Application
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('ma.process', $leaveApplication->id) }}" method="POST">
                @csrf
                <input type="hidden" name="action" value="approve">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="approveComments" class="form-label">Comments (Optional)</label>
                        <textarea class="form-control" id="approveComments" name="comments" rows="3" placeholder="Add any comments about this approval..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle"></i> Approve Application
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="rejectModalLabel">
                    <i class="bi bi-x-circle"></i> Reject Application
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('ma.process', $leaveApplication->id) }}" method="POST">
                @csrf
                <input type="hidden" name="action" value="reject">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="rejectComments" class="form-label">Rejection Reason <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="rejectComments" name="comments" rows="3" placeholder="Please provide a reason for rejection..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-x-circle"></i> Reject Application
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title" id="editModalLabel">
                    <i class="bi bi-pencil"></i> Return for Edit
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('ma.process', $leaveApplication->id) }}" method="POST">
                @csrf
                <input type="hidden" name="action" value="return">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="editComments" class="form-label">Edit Instructions <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="editComments" name="comments" rows="3" placeholder="Please provide instructions for what needs to be edited..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-pencil"></i> Return for Edit
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

@endsection
