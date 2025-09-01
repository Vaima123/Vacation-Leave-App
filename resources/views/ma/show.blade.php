@extends('layouts.public')

@section('title', 'Application Details - MA Dashboard')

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
                                <i class="bi bi-file-text"></i> Application Details
                            </h2>
                            <p class="mb-0">Reference: {{ $leaveApplication->reference_number }}</p>
                        </div>
                        <div>
                            <a href="{{ route('ma.dashboard') }}" class="btn btn-light">
                                <i class="bi bi-arrow-left"></i> Back to Dashboard
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Application Details -->
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-person"></i> Employee Information
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Employee Name:</strong></td>
                                    <td>{{ $leaveApplication->employee->full_name ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Employee Number:</strong></td>
                                    <td>{{ $leaveApplication->employee_no }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Email:</strong></td>
                                    <td>{{ $leaveApplication->employee->email ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Mobile:</strong></td>
                                    <td>{{ $leaveApplication->employee->mobile_no ?? 'N/A' }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Designation:</strong></td>
                                    <td>{{ $leaveApplication->employee->designation->designation_name ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Department:</strong></td>
                                    <td>{{ $leaveApplication->employee->department->department_name ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Faculty:</strong></td>
                                    <td>{{ $leaveApplication->employee->faculty->faculty_name ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Application Date:</strong></td>
                                    <td>{{ $leaveApplication->created_at->format('M d, Y H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-calendar3"></i> Leave Details
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Leave Type:</strong></td>
                                    <td>{{ $leaveApplication->leave_type }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Commencement Date:</strong></td>
                                    <td>{{ $leaveApplication->commencement_date?->format('M d, Y') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Completion Date:</strong></td>
                                    <td>{{ $leaveApplication->completion_date?->format('M d, Y') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Duration:</strong></td>
                                    <td><span class="badge bg-info">{{ $leaveApplication->duration }} days</span></td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Within Vacation Period:</strong></td>
                                    <td>
                                        @if($leaveApplication->falls_within_vacation_period)
                                            <span class="badge bg-success">Yes</span>
                                        @else
                                            <span class="badge bg-warning">No</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Purpose/Remarks:</strong></td>
                                    <td>{{ $leaveApplication->purpose_remarks ?? 'N/A' }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Overseas Travel Details -->
            @if($leaveApplication->travels->isNotEmpty())
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-globe"></i> Overseas Travel Details
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead class="table-primary">
                                <tr>
                                    <th>#</th>
                                    <th>Country</th>
                                    <th>From Date</th>
                                    <th>To Date</th>
                                    <th>Duration</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($leaveApplication->travels as $index => $travel)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td><span class="badge bg-info">{{ $travel->country }}</span></td>
                                    <td>{{ $travel->from_datetime?->format('M d, Y') }}</td>
                                    <td>{{ $travel->to_datetime?->format('M d, Y') }}</td>
                                    <td><span class="badge bg-success">{{ $travel->duration }} days</span></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif

            <!-- Process Timeline -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-clock-history"></i> Process Timeline
                    </h5>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        @foreach($leaveApplication->process_timeline as $step)
                        <div class="timeline-item d-flex align-items-start mb-3">
                            <div class="timeline-marker me-3">
                                @if($step['completed'])
                                    <div class="bg-success rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                        <i class="bi bi-check-circle text-white"></i>
                                    </div>
                                @else
                                    <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                        <span class="text-white fw-bold">{{ $step['details']['id'] }}</span>
                                    </div>
                                @endif
                            </div>
                            <div class="timeline-content flex-grow-1">
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <h6 class="mb-0">{{ $step['details']['name'] }}</h6>
                                    <span class="badge bg-{{ $step['details']['color'] }}">{{ $step['details']['id'] }}</span>
                                </div>
                                <p class="text-muted mb-1">{{ $step['details']['description'] }}</p>
                                @if($step['timestamp'])
                                    <small class="text-muted">Completed: {{ \Carbon\Carbon::parse($step['timestamp'])->format('M d, Y H:i') }}</small>
                                @endif
                                @if($step['comments'])
                                    <div class="mt-2 p-2 bg-light rounded">
                                        <small><strong>Comments:</strong> {{ $step['comments'] }}</small>
                                    </div>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Process Actions -->
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-gear"></i> Process Actions
                    </h5>
                </div>
                <div class="card-body">
                    @php
                        $currentState = $leaveApplication->process_state;
                        $processDetails = $leaveApplication->process_state_details;
                    @endphp

                    <div class="mb-3">
                        <strong>Current Status:</strong>
                        <span class="badge bg-{{ $processDetails['color'] ?? 'secondary' }} ms-2">
                            {{ $processDetails['name'] ?? $currentState }}
                        </span>
                    </div>

                    @if($currentState === 'process_in_ma')
                        <div class="d-grid gap-2">
                            <button type="button" class="btn btn-success" onclick="processApplication({{ $leaveApplication->id }}, 'approve')">
                                <i class="bi bi-check-circle"></i> Approve & Forward to HOD
                            </button>
                            <button type="button" class="btn btn-warning" onclick="processApplication({{ $leaveApplication->id }}, 'return')">
                                <i class="bi bi-arrow-return-left"></i> Return for Editing
                            </button>
                            <button type="button" class="btn btn-danger" onclick="processApplication({{ $leaveApplication->id }}, 'reject')">
                                <i class="bi bi-x-circle"></i> Reject Application
                            </button>
                        </div>
                    @elseif($currentState === 'ma_final_edit')
                        <div class="d-grid gap-2">
                            <button type="button" class="btn btn-success" onclick="finalizeApplication({{ $leaveApplication->id }})">
                                <i class="bi bi-check-circle"></i> Finalize Application
                            </button>
                        </div>
                    @else
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i>
                            No actions available for current state.
                        </div>
                    @endif
                </div>
            </div>

            <!-- Application Status -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-info-circle"></i> Application Info
                    </h5>
                </div>
                <div class="card-body">
                    <table class="table table-sm">
                        <tr>
                            <td><strong>Reference:</strong></td>
                            <td>{{ $leaveApplication->reference_number }}</td>
                        </tr>
                        <tr>
                            <td><strong>Status:</strong></td>
                            <td>
                                @if($leaveApplication->status === 'draft')
                                    <span class="badge bg-warning text-dark">Draft</span>
                                @else
                                    <span class="badge bg-success">Submitted</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Created:</strong></td>
                            <td>{{ $leaveApplication->created_at->format('M d, Y H:i') }}</td>
                        </tr>
                        <tr>
                            <td><strong>Updated:</strong></td>
                            <td>{{ $leaveApplication->updated_at->format('M d, Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Process Application Modal -->
<div class="modal fade" id="processModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Process Application</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="processForm" method="POST">
                @csrf
                <input type="hidden" name="action" id="processAction">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="processComments" class="form-label">Comments</label>
                        <textarea class="form-control" id="processComments" name="comments" rows="4" required></textarea>
                        <small class="form-text text-muted">Please provide detailed comments for this action.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Finalize Application Modal -->
<div class="modal fade" id="finalizeModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Finalize Application</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="finalizeForm" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="finalizeComments" class="form-label">Final Comments</label>
                        <textarea class="form-control" id="finalizeComments" name="comments" rows="4" required></textarea>
                        <small class="form-text text-muted">Please provide final comments before finalizing.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Finalize</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function processApplication(applicationId, action) {
    document.getElementById('processAction').value = action;
            document.getElementById('processForm').action = `/MADashboard/applications/${applicationId}/process`;
    
    let actionText = action.charAt(0).toUpperCase() + action.slice(1);
    document.querySelector('#processModal .modal-title').textContent = `${actionText} Application`;
    
    const modal = new bootstrap.Modal(document.getElementById('processModal'));
    modal.show();
}

function finalizeApplication(applicationId) {
            document.getElementById('finalizeForm').action = `/MADashboard/applications/${applicationId}/final-review`;
    
    const modal = new bootstrap.Modal(document.getElementById('finalizeModal'));
    modal.show();
}
</script>
@endsection
