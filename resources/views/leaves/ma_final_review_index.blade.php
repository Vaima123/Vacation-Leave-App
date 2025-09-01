@extends('layouts.app')

@section('content')
<h1 class="mb-4">Applications for MA Final Review ({{ $currentRole }} View)</h1>

@if ($leavesForReview->isEmpty())
    <div class="alert alert-info">No applications currently require final review by MA.</div>
@else
    <div class="table-responsive">
        <table class="table table-striped table-hover shadow-sm">
            <thead class="bg-primary text-white">
                <tr>
                    <th>ID</th>
                    <th>Applicant Name</th>
                    <th>Leave Type</th> {{-- NEW --}}
                    <th>VC Status</th>
                    <th>MA Final Review Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($leavesForReview as $leave)
                    <tr>
                        <td>{{ $leave->id }}</td>
                        <td>{{ $leave->applicant_name }}</td>
                        <td>{{ $leave->leave_type ?? 'N/A' }}</td> {{-- Display new leave_type --}}
                        <td><span class="badge {{ $leave->vc_status == 'approved' ? 'bg-success' : 'bg-danger' }}">{{ ucfirst($leave->vc_status) }}</span></td>
                        <td><span class="badge {{ $leave->ma_final_review_status == 'acknowledged' ? 'bg-success' : 'bg-warning text-dark' }}">{{ ucfirst($leave->ma_final_review_status) }}</span></td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('leaves.show', $leave->id) }}" class="btn btn-info btn-sm">View Details</a>
                                <a href="{{ route('leaves.ma_final_review_form', $leave->id) }}" class="btn btn-primary btn-sm">Acknowledge & Finalize</a>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection