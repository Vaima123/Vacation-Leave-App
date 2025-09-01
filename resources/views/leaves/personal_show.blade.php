@extends('layouts.public')

@section('content')
<div class="container">
    <h2 class="mb-3">Vacation Leave Request #{{ $requestRow->id }}</h2>
    <div class="alert alert-primary mb-3">
        <strong>Reference Number:</strong> <span class="badge bg-primary fs-5">{{ $requestRow->reference_number ?? 'N/A' }}</span>
    </div>

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card mb-3">
        <div class="card-header">Personal Details</div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4"><strong>Employee ID:</strong> {{ $personalDetails['employee_id'] }}</div>
                <div class="col-md-4"><strong>Name:</strong> {{ $personalDetails['applicant_name'] }}</div>
                <div class="col-md-4"><strong>Designation:</strong> {{ $personalDetails['designation'] }}</div>
            </div>
            <div class="row mt-2">
                <div class="col-md-4"><strong>Department:</strong> {{ $personalDetails['department'] }}</div>
                <div class="col-md-4"><strong>Faculty:</strong> {{ $personalDetails['faculty'] }}</div>
                <div class="col-md-4"><strong>Mobile:</strong> {{ $personalDetails['mobile'] }}</div>
            </div>
            <div class="row mt-2">
                <div class="col-md-4"><strong>Email:</strong> {{ $personalDetails['email'] }}</div>
            </div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header">Requested Details</div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4"><strong>Employee No:</strong> {{ $employeeNo }}</div>
                <div class="col-md-4"><strong>Leave Type:</strong> {{ $requestRow->leave_type }}</div>
                <div class="col-md-4"><strong>Within Vacation:</strong> {{ $requestRow->falls_within_vacation_period ? 'Yes' : 'No' }}</div>
            </div>
            <div class="row mt-2">
                <div class="col-md-4"><strong>Commencement:</strong> {{ \Carbon\Carbon::parse($requestRow->commencement_date)->format('Y-m-d') }}</div>
                <div class="col-md-4"><strong>Completion:</strong> {{ \Carbon\Carbon::parse($requestRow->completion_date)->format('Y-m-d') }}</div>
                <div class="col-md-4"><strong>Submitted:</strong> {{ \Carbon\Carbon::parse($requestRow->created_at)->format('Y-m-d H:i') }}</div>
            </div>
            @if($requestRow->purpose_remarks)
                <div class="mt-2"><strong>Purpose/Remarks:</strong> {{ $requestRow->purpose_remarks }}</div>
            @endif
            <div class="mt-3">
                @if($requestRow->vacation_period_pdf)
                    <a target="_blank" class="btn btn-sm btn-secondary" href="{{ asset('storage/'.$requestRow->vacation_period_pdf) }}">Open Academic Calendar PDF</a>
                @endif
                @if($requestRow->work_coverage_pdf)
                    <a target="_blank" class="btn btn-sm btn-secondary" href="{{ asset('storage/'.$requestRow->work_coverage_pdf) }}">Open Work Coverage PDF</a>
                @endif
            </div>
        </div>
    </div>

    @if($mirroredLeave)
    <div class="card mb-3">
        <div class="card-header">Status of the Application</div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3">
                    <div><strong>MA:</strong> <span class="badge {{ $mirroredLeave->ma_status == 'reviewed' ? 'bg-success' : ($mirroredLeave->ma_status == 'rejected_by_ma' ? 'bg-danger' : 'bg-warning text-dark') }}">{{ ucfirst(str_replace('_',' ', $mirroredLeave->ma_status)) }}</span></div>
                    <div><small>{{ $mirroredLeave->ma_remarks ?? 'N/A' }}</small></div>
                </div>
                <div class="col-md-3">
                    <div><strong>HOD:</strong> <span class="badge {{ $mirroredLeave->hod_status == 'recommended' ? 'bg-success' : ($mirroredLeave->hod_status == 'not recommended' ? 'bg-danger' : ($mirroredLeave->hod_status == 'skipped' ? 'bg-info text-dark' : 'bg-warning text-dark')) }}">{{ ucfirst(str_replace('_',' ', $mirroredLeave->hod_status)) }}</span></div>
                    <div><small>{{ $mirroredLeave->hod_remarks ?? 'N/A' }}</small></div>
                </div>
                <div class="col-md-3">
                    <div><strong>Dean:</strong> <span class="badge {{ $mirroredLeave->dean_status == 'recommended' ? 'bg-success' : ($mirroredLeave->dean_status == 'not recommended' ? 'bg-danger' : ($mirroredLeave->dean_status == 'skipped' ? 'bg-info text-dark' : 'bg-warning text-dark')) }}">{{ ucfirst(str_replace('_',' ', $mirroredLeave->dean_status)) }}</span></div>
                    <div><small>{{ $mirroredLeave->dean_remarks ?? 'N/A' }}</small></div>
                </div>
                <div class="col-md-3">
                    <div><strong>VC:</strong> <span class="badge {{ $mirroredLeave->vc_status == 'approved' ? 'bg-success' : ($mirroredLeave->vc_status == 'not approved' ? 'bg-danger' : 'bg-warning text-dark') }}">{{ ucfirst(str_replace('_',' ', $mirroredLeave->vc_status)) }}</span></div>
                    <div><small>{{ $mirroredLeave->vc_remarks ?? 'N/A' }}</small></div>
                </div>
            </div>
            @if($mirroredLeave->ma_final_review_status)
            <div class="row mt-3">
                <div class="col-md-3">
                    <div><strong>MA Final Review:</strong> <span class="badge {{ $mirroredLeave->ma_final_review_status == 'acknowledged' ? 'bg-success' : 'bg-warning text-dark' }}">{{ ucfirst(str_replace('_',' ', $mirroredLeave->ma_final_review_status)) }}</span></div>
                </div>
            </div>
            @endif
        </div>
    </div>
    @else
    <div class="card mb-3">
        <div class="card-header">Status of the Application</div>
        <div class="card-body">
            <div class="alert alert-info">
                <strong>Note:</strong> This application is currently being processed. The approval status will be displayed here once the application enters the approval workflow.
            </div>
        </div>
    </div>
    @endif

    <div class="card mb-3">
        <div class="card-header">Application Process Timeline</div>
        <div class="card-body">
            @php
                $timeline = \App\Services\ProcessStateService::getProcessTimeline($requestRow->id);
            @endphp
            <div class="timeline">
                @foreach($timeline as $step)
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

    <div class="card mb-3">
        <div class="card-header">Overseas Travel Details</div>
        <div class="card-body">
            @if($travelRows->isEmpty())
                <div class="text-muted">
                    <i class="bi bi-info-circle"></i> No overseas travel details provided
                </div>
            @else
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
                            @foreach($travelRows as $index => $t)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <span class="badge bg-info">{{ $t->country }}</span>
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($t->from_datetime)->format('M d, Y') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($t->to_datetime)->format('M d, Y') }}</td>
                                    <td>
                                        @php
                                            $from = \Carbon\Carbon::parse($t->from_datetime);
                                            $to = \Carbon\Carbon::parse($t->to_datetime);
                                            $duration = $from->diffInDays($to) + 1;
                                        @endphp
                                        <span class="badge bg-success">{{ $duration }} day{{ $duration > 1 ? 's' : '' }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    @if($requestRow->vacation_period_pdf || $requestRow->work_coverage_pdf)
    <div class="card mb-3">
        <div class="card-header">Document Previews</div>
        <div class="card-body">
            <div class="row g-3">
                @if($requestRow->vacation_period_pdf)
                <div class="col-12">
                    <h6 class="mb-2">Academic Calendar Document</h6>
                    <div class="mb-2">
                        <a target="_blank" class="btn btn-sm btn-outline-primary" href="{{ asset('storage/'.$requestRow->vacation_period_pdf) }}">Open in New Tab</a>
                        <a class="btn btn-sm btn-outline-secondary" href="{{ asset('storage/'.$requestRow->vacation_period_pdf) }}" download>Download</a>
                    </div>
                    <iframe src="{{ asset('storage/'.$requestRow->vacation_period_pdf) }}" width="100%" height="400" style="border:1px solid #ddd;" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';"></iframe>
                    <p class="text-muted" style="display:none;">Preview not available. Use the buttons above to view or download.</p>
                </div>
                @endif
                @if($requestRow->work_coverage_pdf)
                <div class="col-12">
                    <h6 class="mb-2">Work Coverage Document</h6>
                    <div class="mb-2">
                        <a target="_blank" class="btn btn-sm btn-outline-primary" href="{{ asset('storage/'.$requestRow->work_coverage_pdf) }}">Open in New Tab</a>
                        <a class="btn btn-sm btn-outline-secondary" href="{{ asset('storage/'.$requestRow->work_coverage_pdf) }}" download>Download</a>
                    </div>
                    <iframe src="{{ asset('storage/'.$requestRow->work_coverage_pdf) }}" width="100%" height="500" style="border:1px solid #ddd;" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';"></iframe>
                    <p class="text-muted" style="display:none;">Preview not available. Use the buttons above to view or download.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
    @endif

    <a href="{{ route('public_leaves.index', ['employeeNo' => $employeeNo]) }}" class="btn btn-secondary">Back to My Requests</a>
</div>
@endsection


