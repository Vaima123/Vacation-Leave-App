@extends('layouts.app')

@section('content')
<div class="card shadow-sm mb-4">
    <div class="card-header bg-primary text-white">
        <h4 class="mb-0">Leave Application Details (ID: {{ $leave->id }}) - ({{ $currentRole }} View)</h4>
    </div>
    <div class="card-body">
        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- Debug Information (only show in development) -->
        @if(config('app.debug'))
            <div class="alert alert-info">
                <strong>Debug Info:</strong><br>
                Leave ID: {{ $leave->id }}<br>
                Employee ID: {{ $leave->employee_id }}<br>
                Current Role: {{ $currentRole }}<br>
                Authenticated Employee ID: {{ Auth::guard('employee')->id() }}<br>
                Employee Relationship Loaded: {{ $leave->relationLoaded('employee') ? 'Yes' : 'No' }}
            </div>
        @endif

        <!-- Basic Information Section -->
        <h5 class="card-title">Basic Information</h5>
        <ul class="list-group list-group-flush mb-3">
            <li class="list-group-item">
                <strong>Employee ID:</strong> 
                @if($leave->employee && $leave->employee->employee_id)
                    {{ $leave->employee->employee_id }}
                @else
                    <span class="text-muted">N/A (Employee relationship not loaded)</span>
                @endif
            </li>
            <li class="list-group-item">
                <strong>Applicant Name:</strong> 
                @if($leave->applicant_name)
                    {{ $leave->applicant_name }}
                @else
                    <span class="text-danger">Missing data</span>
                @endif
            </li>
            <li class="list-group-item">
                <strong>Designation:</strong> 
                @if($leave->designation)
                    {{ $leave->designation }}
                @else
                    <span class="text-danger">Missing data</span>
                @endif
            </li>
            <li class="list-group-item">
                <strong>Department:</strong> 
                @if($leave->department)
                    {{ $leave->department }}
                @else
                    <span class="text-danger">Missing data</span>
                @endif
            </li>
            <li class="list-group-item">
                <strong>Faculty:</strong> 
                @if($leave->faculty)
                    {{ $leave->faculty }}
                @else
                    <span class="text-danger">Missing data</span>
                @endif
            </li>
            <li class="list-group-item">
                <strong>Email:</strong> 
                @if($leave->email)
                    {{ $leave->email }}
                @else
                    <span class="text-danger">Missing data</span>
                @endif
            </li>
            <li class="list-group-item">
                <strong>Mobile:</strong> 
                @if($leave->mobile)
                    {{ $leave->mobile }}
                @else
                    <span class="text-danger">Missing data</span>
                @endif
            </li>
            <li class="list-group-item">
                <strong>Category:</strong> 
                @if($leave->category)
                    {{ $leave->category }}
                @else
                    <span class="text-danger">Missing data</span>
                @endif
            </li>
        </ul>

        <!-- Leave Details Section -->
        <h5 class="card-title">Leave Details</h5>
        <ul class="list-group list-group-flush mb-3">
            <li class="list-group-item">
                <strong>Leave Type:</strong> 
                @if($leave->leave_type)
                    {{ $leave->leave_type }}
                @else
                    <span class="text-muted">N/A</span>
                @endif
            </li>
            <li class="list-group-item">
                <strong>Commencement Date:</strong> 
                @if($leave->commencement_date)
                    {{ $leave->commencement_date->format('Y-m-d') }}
                @else
                    <span class="text-danger">Missing data</span>
                @endif
            </li>
            <li class="list-group-item">
                <strong>Completion Date:</strong> 
                @if($leave->completion_date)
                    {{ $leave->completion_date->format('Y-m-d') }}
                @else
                    <span class="text-danger">Missing data</span>
                @endif
            </li>
            <li class="list-group-item">
                <strong>Duration:</strong> 
                @if($leave->duration_months !== null && $leave->duration_days !== null)
                    {{ $leave->duration_months }} months, {{ $leave->duration_days }} days
                @else
                    <span class="text-muted">N/A</span>
                @endif
            </li>
            <li class="list-group-item">
                <strong>Falls within vacation period:</strong> 
                @if($leave->falls_within_vacation_period !== null)
                    {{ $leave->falls_within_vacation_period ? 'Yes' : 'No' }}
                @else
                    <span class="text-danger">Missing data</span>
                @endif
            </li>
            @if($leave->falls_within_vacation_period && $leave->vacation_period_pdf)
                <li class="list-group-item">
                    <strong>Academic Calendar Document:</strong>
                    <div class="mt-2">
                        <a href="{{ asset('storage/' . $leave->vacation_period_pdf) }}" target="_blank" class="btn btn-primary btn-sm">Open PDF in New Tab</a>
                        <a href="{{ asset('storage/' . $leave->vacation_period_pdf) }}" download class="btn btn-secondary btn-sm">Download PDF</a>
                    </div>
                    <div class="mt-2" style="border: 1px solid #ddd; padding: 10px; background-color: #f8f9fa;">
                        <p class="text-muted mb-2">PDF Preview (if not loading, use the buttons above):</p>
                        <iframe src="{{ asset('storage/' . $leave->vacation_period_pdf) }}" width="100%" height="300" style="border: 1px solid #ddd;" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                            <p class="text-center text-muted">PDF preview not available. Please use the buttons above to view or download the document.</p>
                        </iframe>
                        <p class="text-center text-muted" style="display: none;">PDF preview not available. Please use the buttons above to view or download the document.</p>
                    </div>
                </li>
            @endif
            <li class="list-group-item">
                <strong>Purpose/Remarks:</strong> 
                @if($leave->purpose_remarks)
                    {{ $leave->purpose_remarks }}
                @else
                    <span class="text-muted">N/A</span>
                @endif
            </li>
        </ul>

        <!-- Overseas Travel Details Section (always displayed) -->
        <h5 class="card-title">Overseas Travel Details</h5>
        @if ($leave->travels && $leave->travels->count())
        <ul class="list-group list-group-flush mb-3">
            @foreach($leave->travels as $travel)
                <li class="list-group-item">
                    <strong>Country:</strong> {{ $travel->country }}<br>
                    <strong>From:</strong> {{ \Carbon\Carbon::parse($travel->from_datetime)->format('Y-m-d H:i') }}<br>
                    <strong>To:</strong> {{ \Carbon\Carbon::parse($travel->to_datetime)->format('Y-m-d H:i') }}
                </li>
            @endforeach
        </ul>
        @else
        <ul class="list-group list-group-flush mb-3">
            <li class="list-group-item"><span class="text-muted">N/A</span></li>
        </ul>
        @endif

        <!-- Previous Leave Records Section (conditionally displayed) -->
        @if ($leave->previous_leave_records)
        <h5 class="card-title">Previous Leave Records</h5>
        <ul class="list-group list-group-flush mb-3">
            <li class="list-group-item">{{ $leave->previous_leave_records }}</li>
        </ul>
        @endif

        <!-- Work Coverage Arrangements Section -->
        <h5 class="card-title">Work Coverage Arrangements</h5>
        @if($leave->work_coverage_pdf)
            <div class="mb-3">
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">Uploaded Work Coverage Document</h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <a href="{{ asset('storage/' . $leave->work_coverage_pdf) }}" target="_blank" class="btn btn-primary btn-sm">Open PDF in New Tab</a>
                            <a href="{{ asset('storage/' . $leave->work_coverage_pdf) }}" download class="btn btn-secondary btn-sm">Download PDF</a>
                        </div>
                        <div style="border: 1px solid #ddd; padding: 10px; background-color: #f8f9fa;">
                            <p class="text-muted mb-2">PDF Preview (if not loading, use the buttons above):</p>
                            <iframe src="{{ asset('storage/' . $leave->work_coverage_pdf) }}" width="100%" height="500" style="border: 1px solid #ddd;" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                                <p class="text-center text-muted">PDF preview not available. Please use the buttons above to view or download the document.</p>
                            </iframe>
                            <p class="text-center text-muted" style="display: none;">PDF preview not available. Please use the buttons above to view or download the document.</p>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <ul class="list-group list-group-flush mb-3">
                <li class="list-group-item"><span class="text-muted">No work coverage document uploaded</span></li>
            </ul>
        @endif
        
        <!-- Action Buttons for Draft Applications -->
        @if($leave->draft_status === 'draft' && Auth::guard('employee')->id() === $leave->employee_id)
            <div class="mt-3 mb-3">
                <form action="{{ route('leaves.cancel', $leave->id) }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to cancel this draft application?')">
                        Cancel Draft
                    </button>
                </form>
                <a href="{{ route('leaves.edit', $leave->id) }}" class="btn btn-primary">
                    Continue Editing
                </a>
            </div>
        @endif

        <!-- Upload New PDF Section -->
        <div class="mt-3">
            <form action="{{ route('leaves.upload_work_coverage_pdf', $leave->id) }}" method="POST" enctype="multipart/form-data" id="upload-pdf-form">
                @csrf
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">Upload Work Coverage Document</h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="work_coverage_pdf" class="form-label">Select PDF File</label>
                            <small class="form-text text-muted d-block mb-2">Note: Only PDF files can be uploaded (Max 10MB)</small>
                            <input type="file" class="form-control" id="work_coverage_pdf" name="work_coverage_pdf" accept=".pdf" onchange="handleFileUpload(this)">
                            @error('work_coverage_pdf')<div class="text-danger">{{ $message }}</div>@enderror
                        </div>
                        <div id="pdf-preview-container" style="display: none;">
                            <div class="mb-2">
                                <h6>Preview:</h6>
                                <iframe id="pdf-preview" width="100%" height="300" style="border: 1px solid #ddd;"></iframe>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success">Upload PDF</button>
                    </div>
                </div>
            </form>
        </div>
        
        <script>
            function handleFileUpload(input) {
                const file = input.files[0];
                if (file) {
                    if (file.type !== 'application/pdf') {
                        alert('Please select a PDF file only.');
                        input.value = '';
                        return;
                    }
                    
                    if (file.size > 10 * 1024 * 1024) { // 10MB
                        alert('File size must be less than 10MB.');
                        input.value = '';
                        return;
                    }
                    
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const pdfPreview = document.getElementById('pdf-preview');
                        const container = document.getElementById('pdf-preview-container');
                        pdfPreview.src = e.target.result;
                        container.style.display = 'block';
                    };
                    reader.readAsDataURL(file);
                }
            }
        </script>

        <!-- Applicant's Declaration Section -->
        <h5 class="card-title">Applicant's Declaration</h5>
        <ul class="list-group list-group-flush mb-3">
            <li class="list-group-item">
                Declared on: 
                @if($leave->applicant_declaration_date)
                    {{ $leave->applicant_declaration_date->format('Y-m-d') }}
                @else
                    <span class="text-danger">Missing data</span>
                @endif
            </li>
        </ul>

        <!-- Approval Statuses Section -->
        <h5 class="card-title">Approval Statuses</h5>
        <div class="row">
            <!-- MA Approval Card -->
            <div class="col-md-4 mb-3">
                <div class="card h-100 {{ $leave->ma_status == 'reviewed' ? 'border-success' : ($leave->ma_status == 'rejected_by_ma' ? 'border-danger' : 'border-warning') }}">
                    <div class="card-header bg-light"><strong>MA Review</strong></div>
                    <div class="card-body">
                        <p>Status: <span class="badge {{ $leave->ma_status == 'reviewed' ? 'bg-success' : ($leave->ma_status == 'rejected_by_ma' ? 'bg-danger' : 'bg-warning') }}">{{ ucfirst(str_replace('_', ' ', $leave->ma_status)) }}</span></p>
                        <p>Remarks: {{ $leave->ma_remarks ?? 'N/A' }}</p>
                        <p>Date: {{ $leave->ma_date ? $leave->ma_date->format('Y-m-d') : 'N/A' }}</p>
                        <p>Signature Name: {{ $leave->ma_signature_name ?? 'N/A' }}</p>
                        @if ($currentRole == 'MA' && $leave->ma_status == 'pending')
                            <a href="{{ route('leaves.ma_approve_form', $leave->id) }}" class="btn btn-secondary btn-sm mt-2">Update MA Review</a>
                        @endif
                    </div>
                </div>
            </div>
            <!-- HOD Approval Card -->
            <div class="col-md-4 mb-3">
                <div class="card h-100 {{ $leave->hod_status == 'recommended' ? 'border-success' : ($leave->hod_status == 'not recommended' ? 'border-danger' : ($leave->hod_status == 'skipped' ? 'border-info' : 'border-warning')) }}">
                    <div class="card-header bg-light"><strong>HOD Approval</strong></div>
                    <div class="card-body">
                        <p>Status: <span class="badge {{ $leave->hod_status == 'recommended' ? 'bg-success' : ($leave->hod_status == 'not recommended' ? 'bg-danger' : ($leave->hod_status == 'skipped' ? 'bg-info' : 'bg-warning')) }}">{{ ucfirst(str_replace('_', ' ', $leave->hod_status)) }}</span></p>
                        <p>Remarks: {{ $leave->hod_remarks ?? 'N/A' }}</p>
                        <p>Date: {{ $leave->hod_date ? $leave->hod_date->format('Y-m-d') : 'N/A' }}</p>
                        <p>Signature Name: {{ $leave->hod_signature_name ?? 'N/A' }}</p>
                        @if ($currentRole == 'HOD' && $leave->hod_status == 'pending')
                            <a href="{{ route('leaves.hod_approve_form', $leave->id) }}" class="btn btn-secondary btn-sm mt-2">Update HOD Approval</a>
                        @endif
                    </div>
                </div>
            </div>
            <!-- Dean Approval Card -->
            <div class="col-md-4 mb-3">
                <div class="card h-100 {{ $leave->dean_status == 'recommended' ? 'border-success' : ($leave->dean_status == 'not recommended' ? 'border-danger' : ($leave->dean_status == 'skipped' ? 'border-info' : 'border-warning')) }}">
                    <div class="card-header bg-light"><strong>Dean Approval</strong></div>
                    <div class="card-body">
                        <p>Status: <span class="badge {{ $leave->dean_status == 'recommended' ? 'bg-success' : ($leave->dean_status == 'not recommended' ? 'bg-danger' : ($leave->dean_status == 'skipped' ? 'bg-info' : 'bg-warning')) }}">{{ ucfirst(str_replace('_', ' ', $leave->dean_status)) }}</span></p>
                        <p>Remarks: {{ $leave->dean_remarks ?? 'N/A' }}</p>
                        <p>Date: {{ $leave->dean_date ? $leave->dean_date->format('Y-m-d') : 'N/A' }}</p>
                        <p>Signature Name: {{ $leave->dean_signature_name ?? 'N/A' }}</p>
                        @if ($currentRole == 'Dean' && $leave->dean_status == 'pending')
                            <a href="{{ route('leaves.dean_approve_form', $leave->id) }}" class="btn btn-secondary btn-sm mt-2">Update Dean Approval</a>
                        @endif
                    </div>
                </div>
            </div>
            {{-- Registrar and Bursar approval cards removed as per new paths --}}
            <!-- Vice-Chancellor Approval Card -->
            <div class="col-md-4 mb-3">
                <div class="card h-100 {{ $leave->vc_status == 'approved' ? 'border-success' : ($leave->vc_status == 'not approved' ? 'bg-danger' : 'border-warning') }}">
                    <div class="card-header bg-light"><strong>Vice-Chancellor Approval</strong></div>
                    <div class="card-body">
                        <p>Status: <span class="badge {{ $leave->vc_status == 'approved' ? 'bg-success' : ($leave->vc_status == 'not approved' ? 'bg-danger' : 'bg-warning') }}">{{ ucfirst($leave->vc_status) }}</span></p>
                        <p>Remarks: {{ $leave->vc_remarks ?? 'N/A' }}</p>
                        <p>Date: {{ $leave->vc_date ? $leave->vc_date->format('Y-m-d') : 'N/A' }}</p>
                        <p>Signature Name: {{ $leave->vc_signature_name ?? 'N/A' }}</p>
                        @if ($currentRole == 'VC' && $leave->vc_status == 'pending')
                            <a href="{{ route('leaves.vc_approve_form', $leave->id) }}" class="btn btn-secondary btn-sm mt-2">Update VC Approval</a>
                        @endif
                    </div>
                </div>
            </div>
            <!-- MA Final Review Card -->
            <div class="col-md-4 mb-3">
                <div class="card h-100 {{ $leave->ma_final_review_status == 'acknowledged' ? 'border-success' : 'border-warning' }}">
                    <div class="card-header bg-light"><strong>MA Final Review</strong></div>
                    <div class="card-body">
                        <p>Status: <span class="badge {{ $leave->ma_final_review_status == 'acknowledged' ? 'bg-success' : 'bg-warning' }}">{{ ucfirst($leave->ma_final_review_status) }}</span></p>
                        <p>Remarks: {{ $leave->ma_final_review_remarks ?? 'N/A' }}</p>
                        <p>Date: {{ $leave->ma_final_review_date ? $leave->ma_final_review_date->format('Y-m-d') : 'N/A' }}</p>
                        @if ($currentRole == 'MA' && in_array($leave->vc_status, ['approved', 'not approved']) && $leave->ma_final_review_status == 'pending')
                            <a href="{{ route('leaves.ma_final_review_form', $leave->id) }}" class="btn btn-success btn-sm mt-2">Acknowledge Final Decision</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="mt-4">
            <!-- Back button -->
            <a href="{{ route('leaves.index') }}" class="btn btn-secondary">Back to Applications</a>
            <!-- Edit button, visible to the applicant if MA rejected and editing is allowed -->
            @if (
                $leave->ma_can_edit_applicant_data &&
                Auth::guard('employee')->check() &&
                Auth::guard('employee')->id() == $leave->employee_id
            )
                <a href="{{ route('leaves.edit', $leave->id) }}" class="btn btn-warning">Edit & Resubmit Application</a>
            @endif
        </div>
    </div>
</div>
@endsection