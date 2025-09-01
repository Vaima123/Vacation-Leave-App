@extends('layouts.app')

@section('content')
<h1 class="mb-4">My Leave Applications ({{ $currentRole }} View)</h1>

@if ($maLeaves->isEmpty())
    <div class="alert alert-info">You have not submitted any leave applications yet.</div>
@else
    <div class="table-responsive">
        <table class="table table-striped table-hover shadow-sm">
            <thead class="bg-primary text-white">
                <tr>
                    <th>ID</th>
                    <th>Leave Type</th> {{-- NEW --}}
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
                @foreach ($maLeaves as $leave)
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
                                {{-- MA can edit their own leave if it's rejected by MA --}}
                                @if ($leave->ma_status == 'rejected_by_ma')
                                    <a href="{{ route('leaves.edit', $leave->id) }}" class="btn btn-warning btn-sm">Edit & Resubmit</a>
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