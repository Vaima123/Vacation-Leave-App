@extends('layouts.public')

@section('title', 'My Leave Applications - MA Dashboard')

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
                                <i class="bi bi-person"></i> My Leave Applications
                            </h2>
                            <p class="mb-0">Employee #{{ $maEmployeeNo }} - Personal Applications</p>
                        </div>
                        <div>
                            <a href="{{ route('ma.dashboard') }}" class="btn btn-light">
                                <i class="bi bi-arrow-left"></i> Back to Dashboard
                            </a>
                            <a href="/leaves/{{ $maEmployeeNo }}/create" class="btn btn-light">
                                <i class="bi bi-plus-circle"></i> Apply for Leave
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ $personalLeaves->count() }}</h4>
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
                            <h4 class="mb-0">{{ $personalLeaves->where('status', 'draft')->count() }}</h4>
                            <p class="mb-0">Drafts</p>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-pencil fa-2x"></i>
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
                            <h4 class="mb-0">{{ $personalLeaves->where('status', 'submitted')->count() }}</h4>
                            <p class="mb-0">Submitted</p>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-send fa-2x"></i>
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
                            <h4 class="mb-0">{{ $personalLeaves->where('process_state', 'ma_finalize')->count() }}</h4>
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

    <!-- Applications Table -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-list-ul"></i> My Leave Applications
                    </h5>
                </div>
                <div class="card-body">
                    @if($personalLeaves->isEmpty())
                        <div class="text-center py-5">
                            <i class="bi bi-inbox fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No leave applications found</h5>
                            <p class="text-muted">You haven't submitted any leave applications yet.</p>
                            <a href="/leaves/{{ $maEmployeeNo }}/create" class="btn btn-primary">
                                <i class="bi bi-plus-circle"></i> Apply for Leave
                            </a>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-primary">
                                    <tr>
                                        <th>Reference</th>
                                        <th>Leave Type</th>
                                        <th>Duration</th>
                                        <th>From</th>
                                        <th>To</th>
                                        <th>Process State</th>
                                        <th>Status</th>
                                        <th>Created</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($personalLeaves as $leave)
                                    <tr>
                                        <td>
                                            <span class="badge bg-primary">{{ $leave->reference_number }}</span>
                                        </td>
                                        <td>{{ $leave->leave_type }}</td>
                                        <td>
                                            <span class="badge bg-info">{{ $leave->duration }} days</span>
                                        </td>
                                        <td>{{ $leave->commencement_date?->format('M d, Y') }}</td>
                                        <td>{{ $leave->completion_date?->format('M d, Y') }}</td>
                                        <td>
                                            @php
                                                $processDetails = \App\Services\ProcessStateService::getProcessStateDetails($leave->process_state);
                                            @endphp
                                            @if($processDetails)
                                                <div class="d-flex align-items-center gap-1">
                                                    <i class="bi {{ $processDetails['icon'] }}"></i>
                                                    <span class="badge bg-{{ $processDetails['color'] }}">{{ $processDetails['id'] }}</span>
                                                </div>
                                                <small class="text-muted d-block">{{ $processDetails['name'] }}</small>
                                            @else
                                                <span class="badge bg-secondary">Unknown</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($leave->status === 'draft')
                                                <span class="badge bg-warning text-dark">Draft</span>
                                            @else
                                                <span class="badge bg-success">Submitted</span>
                                            @endif
                                        </td>
                                        <td>{{ $leave->created_at->format('M d, Y H:i') }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                @if($leave->status === 'draft')
                                                    <a href="/{{ $maEmployeeNo }}/drafts/{{ $leave->id }}/edit" 
                                                       class="btn btn-sm btn-warning">
                                                        <i class="bi bi-pencil"></i> Edit Draft
                                                    </a>
                                                @else
                                                    <a href="/leaves/{{ $maEmployeeNo }}/requests/{{ $leave->id }}" 
                                                       class="btn btn-sm btn-info">
                                                        <i class="bi bi-eye"></i> View
                                                    </a>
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
            </div>
        </div>
    </div>
</div>
@endsection
