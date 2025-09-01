@extends('layouts.public')

@section('content')
<div class="container">
    <h2 class="mb-3">My Vacation Leave Requests</h2>

    <div class="mb-3">
        <a href="{{ route('public_leaves.create', ['employeeNo' => $employeeNo]) }}" class="btn btn-success">Apply for New Leave</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($requests->isEmpty())
        <div class="alert alert-info">No requests yet.</div>
    @else
        <div class="table-responsive">
            <table class="table table-striped table-hover shadow-sm">
                                        <thead class="bg-primary text-white">
                            <tr>
                                <th>ID</th>
                                <th>Reference</th>
                                <th>Leave Type</th>
                                <th>Commencement</th>
                                <th>Completion</th>
                                <th>Within Vacation</th>
                                <th>Overseas Travel</th>
                                <th>Process State</th>
                                <th>Status</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                <tbody>
                    @foreach($requests as $r)
                        <tr>
                            <td>{{ $r->id }}</td>
                            <td>
                                @if($r->reference_number)
                                    <span class="badge bg-primary fs-6">{{ $r->reference_number }}</span>
                                @else
                                    <span class="badge bg-secondary">N/A</span>
                                @endif
                            </td>
                            <td>{{ $r->leave_type }}</td>
                            <td>{{ \Carbon\Carbon::parse($r->commencement_date)->format('Y-m-d') }}</td>
                            <td>{{ \Carbon\Carbon::parse($r->completion_date)->format('Y-m-d') }}</td>
                            <td>{{ $r->falls_within_vacation_period ? 'Yes' : 'No' }}</td>
                            <td>
                                @php
                                    $travelCount = DB::table('vacation_leave_travels')->where('request_id', $r->id)->count();
                                @endphp
                                @if($travelCount > 0)
                                    <span class="badge bg-info">{{ $travelCount }} countrie{{ $travelCount > 1 ? 's' : 'y' }}</span>
                                @else
                                    <span class="badge bg-secondary">None</span>
                                @endif
                            </td>
                            <td>
                                @php
                                    $processDetails = \App\Services\ProcessStateService::getProcessStateDetails($r->process_state ?? 'editing');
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
                                @if(isset($r->status))
                                    @if($r->status == 'draft')
                                        <span class="badge bg-warning text-dark">Draft</span>
                                    @elseif($r->status == 'submitted')
                                        <span class="badge bg-success">Submitted</span>
                                    @else
                                        <span class="badge bg-secondary">{{ ucfirst($r->status) }}</span>
                                    @endif
                                @else
                                    <span class="badge bg-secondary">No Status</span>
                                @endif
                            </td>
                            <td>{{ \Carbon\Carbon::parse($r->created_at)->format('Y-m-d H:i') }}</td>
                            <td>
                                @if(isset($r->status) && $r->status == 'draft')
                                    <a class="btn btn-sm btn-warning" href="{{ route('public_leaves.edit', ['employeeNo' => $employeeNo, 'id' => $r->id]) }}">Edit Draft</a>
                                @elseif(isset($r->process_state) && $r->process_state == 'returned_edit')
                                    <a class="btn btn-sm btn-danger" href="{{ route('public_leaves.edit', ['employeeNo' => $employeeNo, 'id' => $r->id]) }}">Edit & Resubmit</a>
                                @else
                                    <a class="btn btn-sm btn-info" href="{{ route('public_leaves.show', ['employeeNo' => $employeeNo, 'id' => $r->id]) }}">View</a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    @if(isset($leaves) && $leaves->isNotEmpty())
        <h3 class="mt-4">Approval Status (System)</h3>
        <div class="table-responsive">
            <table class="table table-striped table-hover shadow-sm">
                <thead class="bg-secondary text-white">
                    <tr>
                        <th>ID</th>
                        <th>Leave Type</th>
                        <th>Commencement</th>
                        <th>Completion</th>
                        <th>MA</th>
                        <th>HOD</th>
                        <th>Dean</th>
                        <th>VC</th>
                        <th>Created</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($leaves as $leave)
                        <tr>
                            <td>{{ $leave->id }}</td>
                            <td>{{ $leave->leave_type ?? 'Vacation Leave' }}</td>
                            <td>{{ optional($leave->commencement_date)->format('Y-m-d') }}</td>
                            <td>{{ optional($leave->completion_date)->format('Y-m-d') }}</td>
                            <td>{{ ucfirst(str_replace('_',' ', $leave->ma_status)) }}</td>
                            <td>{{ ucfirst(str_replace('_',' ', $leave->hod_status)) }}</td>
                            <td>{{ ucfirst(str_replace('_',' ', $leave->dean_status)) }}</td>
                            <td>{{ ucfirst(str_replace('_',' ', $leave->vc_status)) }}</td>
                            <td>{{ \Carbon\Carbon::parse($leave->created_at)->format('Y-m-d H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection


