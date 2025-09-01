@extends('layouts.app')

@section('content')
<h1 class="mb-4">All Leave Applications ({{ $currentRole }} View)</h1>

<div class="d-flex justify-content-between align-items-center mb-3">
    @if(Session::get('current_role') != 'VC') {{-- VC does not apply for leave --}}
        <a href="{{ route('leaves.create') }}" class="btn btn-success">Apply for New Leave</a>
    @else
        <div></div> {{-- Placeholder to keep alignment if button is hidden --}}
    @endif
    <div class="btn-group" role="group" aria-label="Filter by Category">
        <a href="{{ route('leaves.index') }}" class="btn {{ is_null($selectedCategory) ? 'btn-primary' : 'btn-outline-primary' }}">All Categories</a>
        <a href="{{ route('leaves.index', ['category' => 'Academic']) }}" class="btn {{ $selectedCategory == 'Academic' ? 'btn-primary' : 'btn-outline-primary' }}">Academic</a>
        <a href="{{ route('leaves.index', ['category' => 'Executive Officer']) }}" class="btn {{ $selectedCategory == 'Executive Officer' ? 'btn-primary' : 'btn-outline-primary' }}">Executive Officers</a>
        <a href="{{ route('leaves.index', ['category' => 'Academic Support']) }}" class="btn {{ $selectedCategory == 'Academic Support' ? 'btn-primary' : 'btn-outline-primary' }}">Academic Support</a>
    </div>
</div>

@if ($leaves->isEmpty())
    <div class="alert alert-info">No leave applications found for this category or your role.</div>
@else
    <div class="table-responsive">
        <table class="table table-striped table-hover shadow-sm">
            <thead class="bg-primary text-white">
                <tr>
                    <th>ID</th>
                    <th>Emp ID</th>
                    <th>Applicant Name</th>
                    <th>Category</th>
                    <th>Leave Type</th> {{-- NEW COLUMN --}}
                    <th>Commencement Date</th>
                    <th>Completion Date</th>
                    <th>MA Status</th>
                    <th>HOD Status</th>
                    <th>Dean Status</th>
                    <th>VC Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($leaves as $leave)
                    @php
                        // Determine overall status for row color
                        $isVcApproved = ($leave->vc_status == 'approved');
                        $isVcRejected = ($leave->vc_status == 'not approved');
                        $rowClass = '';
                        if ($isVcApproved) {
                            $rowClass = 'table-success'; // Green if fully approved by VC
                        } elseif ($isVcRejected) {
                            $rowClass = 'table-danger'; // Red if rejected by VC
                        }
                    @endphp
                    <tr class="{{ $rowClass }}">
                        <td>{{ $leave->id }}</td>
                        <td>{{ $leave->employee->employee_id ?? 'N/A' }}</td>
                        <td>{{ $leave->applicant_name }}</td>
                        <td>{{ $leave->category }}</td>
                        <td>{{ $leave->leave_type ?? 'N/A' }}</td> {{-- Display new leave_type --}}
                        <td>{{ $leave->commencement_date ? $leave->commencement_date->format('Y-m-d') : 'N/A' }}</td>
                        <td>{{ $leave->completion_date ? $leave->completion_date->format('Y-m-d') : 'N/A' }}</td>
                        <td><span class="badge {{ $leave->ma_status == 'reviewed' ? 'bg-success' : ($leave->ma_status == 'rejected_by_ma' ? 'bg-danger' : 'bg-warning text-dark') }}">{{ ucfirst(str_replace('_', ' ', $leave->ma_status)) }}</span></td>
                        <td><span class="badge {{ $leave->hod_status == 'recommended' ? 'bg-success' : ($leave->hod_status == 'not recommended' ? 'bg-danger' : ($leave->hod_status == 'skipped' ? 'bg-info text-dark' : 'bg-warning text-dark')) }}">{{ ucfirst(str_replace('_', ' ', $leave->hod_status)) }}</span></td>
                        <td><span class="badge {{ $leave->dean_status == 'recommended' ? 'bg-success' : ($leave->dean_status == 'not recommended' ? 'bg-danger' : ($leave->dean_status == 'skipped' ? 'bg-info text-dark' : 'bg-warning text-dark')) }}">{{ ucfirst(str_replace('_', ' ', $leave->dean_status)) }}</span></td>
                        <td><span class="badge {{ $leave->vc_status == 'approved' ? 'bg-success' : ($leave->vc_status == 'not approved' ? 'bg-danger' : 'bg-warning text-dark') }}">{{ ucfirst(str_replace('_', ' ', $leave->vc_status)) }}</span></td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('leaves.show', $leave->id) }}" class="btn btn-info btn-sm">View</a>

                                {{-- MA Edit button (only if MA can edit applicant data and current role is MA) --}}
                                @if ($currentRole == 'MA' && $leave->ma_can_edit_applicant_data)
                                    <a href="{{ route('leaves.edit', $leave->id) }}" class="btn btn-warning btn-sm">MA Edit</a>
                                @endif

                                {{-- Approval buttons based on current role and status --}}
                                @if ($currentRole == 'MA' && $leave->ma_status == 'pending')
                                    <a href="{{ route('leaves.ma_approve_form', $leave->id) }}" class="btn btn-secondary btn-sm">MA Review</a>
                                @endif
                                @if ($currentRole == 'HOD' && $leave->hod_status == 'pending')
                                    <a href="{{ route('leaves.hod_approve_form', $leave->id) }}" class="btn btn-secondary btn-sm">HOD Review</a>
                                @endif
                                @if ($currentRole == 'Dean' && $leave->dean_status == 'pending')
                                    <a href="{{ route('leaves.dean_approve_form', $leave->id) }}" class="btn btn-secondary btn-sm">Dean Review</a>
                                @endif
                                {{-- Registrar and Bursar approval buttons removed from main flow --}}
                                @if ($currentRole == 'VC' && $leave->vc_status == 'pending')
                                    <a href="{{ route('leaves.vc_approve_form', $leave->id) }}" class="btn btn-secondary btn-sm">VC Review</a>
                                @endif

                                {{-- MA Final Review/Acknowledge button --}}
                                @if ($currentRole == 'MA' && in_array($leave->vc_status, ['approved', 'not approved']) && $leave->ma_final_review_status == 'pending')
                                    <a href="{{ route('leaves.ma_final_review_form', $leave->id) }}" class="btn btn-success btn-sm">MA Final Review</a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection