@extends('layouts.public')

@section('title', 'MA Dashboard - University Leave App')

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
                                <i class="bi bi-person-badge"></i> MA Dashboard
                            </h2>
                            <p class="mb-0">Manager Assistant: {{ $ma->full_name }} (Employee #{{ $ma->employee_no }})</p>
                        </div>
                        <div class="text-end">
                            <a href="{{ route('ma.personal') }}" class="btn btn-light">
                                <i class="bi bi-person"></i> My Leave Applications
                            </a>
                            <a href="{{ route('ma.export') }}" class="btn btn-light">
                                <i class="bi bi-download"></i> Export Data
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ $statistics['total'] }}</h4>
                            <p class="mb-0">Total Applications</p>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-file-text fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-dark">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ $statistics['needs_attention'] }}</h4>
                            <p class="mb-0">Needs Attention</p>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-exclamation-triangle fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ $statistics['pending'] }}</h4>
                            <p class="mb-0">Pending</p>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-clock fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ $statistics['finalized'] }}</h4>
                            <p class="mb-0">Finalized</p>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-check-circle fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Managed Employees Summary -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-people"></i> Managed Employees ({{ $managedEmployees->count() }})
                    </h5>
                </div>
                <div class="card-body">
                    <x-employee-list :employees="$managedEmployees" role="ma" />
                </div>
            </div>
        </div>
    </div>

    <!-- Applications by Process State -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-list-task"></i> Leave Applications by Process State
                    </h5>
                </div>
                <div class="card-body">
                    <div class="nav nav-tabs" id="applicationTabs" role="tablist">
                        @php
                            $states = [
                                'process_in_ma' => 'Process in MA',
                                'returned_edit' => 'Returned for Edit',
                                'hod_process' => 'HOD Process',
                                'dean_process' => 'Dean Process',
                                'vc_approve' => 'VC Approval',
                                'ma_final_edit' => 'MA Final Edit',
                                'ma_finalize' => 'Finalized'
                            ];
                        @endphp
                        
                        @foreach($states as $state => $label)
                        @php
                            $stateDetails = \App\Services\ProcessStateService::getProcessStateDetails($state);
                            $applications = $applicationsByState[$state] ?? collect();
                        @endphp
                        <button class="nav-link {{ $loop->first ? 'active' : '' }}" 
                                id="tab-{{ $state }}" 
                                data-bs-toggle="tab" 
                                data-bs-target="#content-{{ $state }}" 
                                type="button" 
                                role="tab">
                            <i class="bi {{ $stateDetails['icon'] ?? 'bi-circle' }}"></i>
                            {{ $label }}
                            <span class="badge bg-{{ $stateDetails['color'] ?? 'secondary' }} ms-1">{{ $applications->count() }}</span>
                        </button>
                        @endforeach
                    </div>

                    <div class="tab-content mt-3" id="applicationTabsContent">
                        @foreach($states as $state => $label)
                        @php
                            $stateDetails = \App\Services\ProcessStateService::getProcessStateDetails($state);
                            $applications = $applicationsByState[$state] ?? collect();
                        @endphp
                        <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" 
                             id="content-{{ $state }}" 
                             role="tabpanel">
                            
                            @if($applications->isEmpty())
                                <div class="text-center py-4">
                                    <i class="bi bi-inbox fa-3x text-muted"></i>
                                    <p class="text-muted mt-2">No applications in {{ $label }} state</p>
                                </div>
                            @else
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover">
                                        <thead class="table-{{ $stateDetails['color'] ?? 'secondary' }}">
                                            <tr>
                                                <th>Reference</th>
                                                <th>Employee</th>
                                                <th>Leave Type</th>
                                                <th>Duration</th>
                                                <th>From</th>
                                                <th>To</th>
                                                <th>Status</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($applications as $application)
                                            <tr>
                                                <td>
                                                    <span class="badge bg-primary">{{ $application->reference_number }}</span>
                                                </td>
                                                <td>
                                                    <div>
                                                        <strong>{{ $application->employee->full_name ?? 'N/A' }}</strong>
                                                        <br>
                                                        <small class="text-muted">#{{ $application->employee_no }}</small>
                                                    </div>
                                                </td>
                                                <td>{{ $application->leave_type }}</td>
                                                <td>
                                                    <span class="badge bg-info">{{ $application->duration }} days</span>
                                                </td>
                                                <td>{{ $application->commencement_date?->format('M d, Y') }}</td>
                                                <td>{{ $application->completion_date?->format('M d, Y') }}</td>
                                                <td>
                                                    <span class="badge bg-{{ $stateDetails['color'] ?? 'secondary' }}">
                                                        {{ $stateDetails['name'] ?? $state }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <a href="{{ route('ma.show', $application->id) }}" 
                                                           class="btn btn-sm btn-outline-primary">
                                                            <i class="bi bi-eye"></i> View
                                                        </a>
                                                        
                                                        @if($state === 'process_in_ma')
                                                        <button type="button" 
                                                                class="btn btn-sm btn-outline-success dropdown-toggle dropdown-toggle-split" 
                                                                data-bs-toggle="dropdown">
                                                        </button>
                                                        <ul class="dropdown-menu">
                                                            <li>
                                                                <a class="dropdown-item" href="#" 
                                                                   onclick="processApplication({{ $application->id }}, 'approve')">
                                                                    <i class="bi bi-check-circle"></i> Approve
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a class="dropdown-item" href="#" 
                                                                   onclick="processApplication({{ $application->id }}, 'return')">
                                                                    <i class="bi bi-arrow-return-left"></i> Return for Edit
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a class="dropdown-item" href="#" 
                                                                   onclick="processApplication({{ $application->id }}, 'reject')">
                                                                    <i class="bi bi-x-circle"></i> Reject
                                                                </a>
                                                            </li>
                                                        </ul>
                                                        @endif
                                                        
                                                        @if($state === 'ma_final_edit')
                                                        <button type="button" 
                                                                class="btn btn-sm btn-outline-success" 
                                                                onclick="finalizeApplication({{ $application->id }})">
                                                            <i class="bi bi-check-circle"></i> Finalize
                                                        </button>
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                        @endforeach
                    </div>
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
