@extends('layouts.app')

@section('content')
<h1 class="mb-4">Employee Leave Summary ({{ $currentRole }} View)</h1>

<div class="card shadow-sm mb-4">
    <div class="card-header bg-light">
        <h5 class="mb-0">Filter Leaves</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('leaves.employee_summary') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label for="employee_id" class="form-label">Employee ID</label>
                <input type="text" class="form-control" id="employee_id" name="employee_id" value="{{ request('employee_id') }}" placeholder="e.g., 001">
            </div>
            <div class="col-md-3">
                <label for="year" class="form-label">Year</label>
                <input type="number" class="form-control" id="year" name="year" value="{{ request('year') }}" placeholder="e.g., 2024">
            </div>
            <div class="col-md-3">
                <label for="month" class="form-label">Month</label>
                <input type="number" class="form-control" id="month" name="month" value="{{ request('month') }}" min="1" max="12" placeholder="e.g., 7">
            </div>
            <div class="col-md-3">
                <label for="day" class="form-label">Day</label>
                <input type="number" class="form-control" id="day" name="day" value="{{ request('day') }}" min="1" max="31" placeholder="e.g., 15">
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary">Apply Filters</button>
                <a href="{{ route('leaves.employee_summary') }}" class="btn btn-secondary">Clear Filters</a>
            </div>
        </form>
    </div>
</div>

@if (session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

@if ($leaves->isEmpty())
    <div class="alert alert-info">No leave records found matching your criteria.</div>
@else
    <div class="table-responsive">
        <table class="table table-striped table-hover shadow-sm">
            <thead class="bg-primary text-white">
                <tr>
                    <th>Emp ID</th>
                    <th>Applicant Name</th>
                    <th>Designation</th>
                    <th>Category</th>
                    <th>Leave Type</th> {{-- NEW --}}
                    <th>Commencement Date</th>
                    <th>Completion Date</th>
                    <th>VC Status</th>
                    <th>MA Final Review</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($leaves as $leave)
                    <tr>
                        <td>{{ $leave->employee->employee_id ?? 'N/A' }}</td>
                        <td>{{ $leave->applicant_name }}</td>
                        <td>{{ $leave->designation }}</td>
                        <td>{{ $leave->category }}</td>
                        <td>{{ $leave->leave_type ?? 'N/A' }}</td> {{-- Display new leave_type --}}
                        <td>{{ $leave->commencement_date ? $leave->commencement_date->format('Y-m-d') : 'N/A' }}</td>
                        <td>{{ $leave->completion_date ? $leave->completion_date->format('Y-m-d') : 'N/A' }}</td>
                        <td><span class="badge {{ $leave->vc_status == 'approved' ? 'bg-success' : ($leave->vc_status == 'not approved' ? 'bg-danger' : 'bg-warning text-dark') }}">{{ ucfirst($leave->vc_status) }}</span></td>
                        <td><span class="badge {{ $leave->ma_final_review_status == 'acknowledged' ? 'bg-success' : 'bg-warning text-dark' }}">{{ ucfirst($leave->ma_final_review_status) }}</span></td>
                        <td>
                            <a href="{{ route('leaves.show', $leave->id) }}" class="btn btn-info btn-sm">View</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection