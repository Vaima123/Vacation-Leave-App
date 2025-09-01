@extends('layouts.public')

@section('content')
<style>
    .leave-app-container {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f4f6fb;
        padding: 2rem 0;
    }
    .leave-app-card {
        background: #fff;
        border-radius: 1.25rem;
        box-shadow: 0 4px 24px rgba(0,0,0,0.10);
        max-width: 1200px;
        width: 100%;
        margin: 0 auto;
        overflow: hidden;
    }
    .leave-app-header {
        background: linear-gradient(90deg, #fefeff 0%, #f5f5f7 100%);
        color: #000000;
        padding: 2.5rem 1rem 2rem 1rem;
        text-align: center;
    }
    .leave-app-title {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 0.25rem;
    }
    .leave-app-body {
        padding: 3rem 3rem 2rem 3rem;
    }
    .leave-section {
        background: #f4f8fd;
        border: 1px solid #e3e6f0;
        border-radius: 1rem;
        padding: 2rem 1.5rem;
        margin-bottom: 2rem;
        box-shadow: 0 2px 8px rgba(78,115,223,0.03);
    }
    .leave-section legend {
        font-size: 1.3rem;
        font-weight: bold;
        color: #fff;
        margin-bottom: 1.2rem;
        width: 100%;
        padding: 0.5em 1.2em;
        background: rgba(128,0,0,0.85);
        border-radius: 0.7em;
        display: block;
        box-shadow: 0 2px 8px rgba(128,0,0,0.08);
        line-height: 2;
        text-align: left;
    }
    .form-control, .form-select {
        border-radius: 0.5rem;
        border: 1px solid #d1d5db;
        font-size: 1.1rem;
        padding: 0.75rem 1rem;
    }
    .form-control:focus, .form-select:focus {
        border-color: #4e73df;
        box-shadow: 0 0 0 0.2rem rgba(78,115,223,0.10);
    }
    .btn-leave-submit {
        background: linear-gradient(90deg, #375a7f 0%, #4e73df 100%);
        color: #fff;
        font-weight: 600;
        letter-spacing: 1px;
        border-radius: 0.5rem;
        padding: 1rem 0;
        font-size: 1.25rem;
        border: none;
        transition: background 0.2s;
    }
    .btn-leave-submit:hover {
        background: linear-gradient(90deg, #4e73df 0%, #375a7f 100%);
        color: #fff;
    }
    @media (max-width: 1300px) {
        .leave-app-card {
            max-width: 98vw;
        }
    }
    @media (max-width: 900px) {
        .leave-app-body {
            padding: 1.5rem 0.5rem 1.5rem 0.5rem;
        }
    }
    @media (max-width: 600px) {
        .leave-app-header {
            padding: 1.5rem 0.5rem 1rem 0.5rem;
        }
        .leave-app-title {
            font-size: 1.5rem;
        }
        .leave-app-body {
            padding: 1rem 0.25rem 1rem 0.25rem;
        }
        .leave-app-card {
            border-radius: 0.5rem;
        }
        .leave-section {
            padding: 1rem 0.5rem;
        }
        .leave-section legend {
            padding: 0.5em 0.7em;
            font-size: 1.1rem;
        }
    }
</style>
<div class="leave-app-container">
    <div class="leave-app-card">
        <div class="leave-app-header">
                         <div class="leave-app-title">University Leave App</div>
            <div class="alert alert-primary mt-3">
                <strong>Reference Number:</strong> <span class="badge bg-primary fs-5">{{ $referenceNumber }}</span>
            </div>
        </div>
        <div class="leave-app-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form action="{{ route('public_leaves.store', ['employeeNo' => $employeeNo]) }}" method="POST" enctype="multipart/form-data" id="leave-form">
                @csrf
                                        <!-- Hidden field for draft functionality -->
                        <input type="hidden" name="save_as_draft" id="save_as_draft" value="0">
                        <!-- Hidden field for reference number -->
                        <input type="hidden" name="reference_number" value="{{ $referenceNumber }}">
                <fieldset class="leave-section">
                    <legend>Personal Details</legend>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="employee_id" class="form-label">Employee ID <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="employee_id_display" value="{{ old('employee_id', $prefilledData['employee_id'] ?? '') }}" readonly>
                            <input type="hidden" name="employee_id" value="{{ old('employee_id', $prefilledData['employee_id'] ?? '') }}">
                            @error('employee_id')<div class="text-danger">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="applicant_name" class="form-label">Full Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="applicant_name" name="applicant_name" value="{{ old('applicant_name', $prefilledData['applicant_name'] ?? '') }}" readonly required>
                            <input type="hidden" name="applicant_name" value="{{ old('applicant_name', $prefilledData['applicant_name'] ?? '') }}">
                            @error('applicant_name')<div class="text-danger">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="designation" class="form-label">Designation <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="designation" name="designation" value="{{ old('designation', $prefilledData['designation'] ?? '') }}" readonly required>
                            <input type="hidden" name="designation" value="{{ old('designation', $prefilledData['designation'] ?? '') }}">
                            @error('designation')<div class="text-danger">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="department" class="form-label">Department <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="department" name="department" value="{{ old('department', $prefilledData['department'] ?? '') }}" readonly required>
                            <input type="hidden" name="department" value="{{ old('department', $prefilledData['department'] ?? '') }}">
                            @error('department')<div class="text-danger">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="faculty" class="form-label">Faculty <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="faculty" name="faculty" value="{{ old('faculty', $prefilledData['faculty'] ?? '') }}" readonly required>
                            <input type="hidden" name="faculty" value="{{ old('faculty', $prefilledData['faculty'] ?? '') }}">
                            @error('faculty')<div class="text-danger">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="mobile" class="form-label">Mobile Number <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="mobile" name="mobile" value="{{ old('mobile', $prefilledData['mobile'] ?? '') }}" readonly required>
                            <input type="hidden" name="mobile" value="{{ old('mobile', $prefilledData['mobile'] ?? '') }}">
                            @error('mobile')<div class="text-danger">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email (optional)</label>
                            <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $prefilledData['email'] ?? '') }}" readonly>
                            <input type="hidden" name="email" value="{{ old('email', $prefilledData['email'] ?? '') }}">
                            @error('email')<div class="text-danger">{{ $message }}</div>@enderror
                        </div>
                        
                    </div>
                </fieldset>
                <fieldset class="leave-section">
                    <legend>Details of Vacation Leave Requested</legend>
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label for="leave_type" class="form-label">Leave Type</label>
                            <input type="text" class="form-control" id="leave_type_display" value="Vacation Leave" readonly>
                            <input type="hidden" id="leave_type" name="leave_type" value="Vacation Leave">
                        </div>
                        <div class="col-md-6">
                            <label for="commencement_date" class="form-label">Commencement Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="commencement_date" name="commencement_date" value="{{ old('commencement_date') }}" required>
                            @error('commencement_date')<div class="text-danger">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="completion_date" class="form-label">Completion Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="completion_date" name="completion_date" value="{{ old('completion_date') }}" required>
                            @error('completion_date')<div class="text-danger">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label d-block">Does this leave request fall within the Vacation period of the Faculty? <span class="text-danger">*</span></label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="falls_within_vacation_period" id="vacation_yes" value="1" {{ old('falls_within_vacation_period') == '1' ? 'checked' : '' }} required onchange="toggleVacationPeriodPdf()">
                                <label class="form-check-label" for="vacation_yes">Yes</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="falls_within_vacation_period" id="vacation_no" value="0" {{ old('falls_within_vacation_period') == '0' ? 'checked' : '' }} required onchange="toggleVacationPeriodPdf()">
                                <label class="form-check-label" for="vacation_no">No</label>
                            </div>
                            @error('falls_within_vacation_period')<div class="text-danger">{{ $message }}</div>@enderror
                            <small class="form-text text-muted">(Please attach a copy of the Academic Calendar if "Yes" is selected)</small>
                        </div>
                        <div class="col-12" id="vacation-period-pdf-section" style="display: none;">
                            <label for="vacation_period_pdf" class="form-label">Please Upload Academic Calendar Document</label>
                            <small class="form-text text-muted d-block mb-2">Note: Only PDF files can be uploaded</small>
                            <input type="file" class="form-control" id="vacation_period_pdf" name="vacation_period_pdf" accept=".pdf" onchange="handleVacationPeriodFileUpload(this)">
                            @error('vacation_period_pdf')<div class="text-danger">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12" id="vacation-period-pdf-preview-container" style="display: none;">
                            <div class="card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0">Uploaded Academic Calendar PDF Preview</h6>
                                    <button type="button" class="btn btn-danger btn-sm" onclick="removeVacationPeriodPdf()">Remove PDF</button>
                                </div>
                                <div class="card-body">
                                    <iframe id="vacation-period-pdf-preview" width="100%" height="400" style="border: 1px solid #ddd;"></iframe>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <label for="purpose_remarks" class="form-label">Purpose of the Vacation Leave and any other remarks</label>
                            <textarea class="form-control" id="purpose_remarks" name="purpose_remarks" rows="3">{{ old('purpose_remarks') }}</textarea>
                        </div>
                    </div>
                </fieldset>
                <fieldset class="leave-section">
                    <legend>If the above Vacation Leave is to be spent overseas, please provide details</legend>
                    <input type="hidden" name="overseas_travel_instruction" value="If the above Vacation Leave is to be spent overseas, please provide details">
                    <div id="travel-container">
                        <div class="travel-entry border rounded p-3 mb-3">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label">Country</label>
                                    <select class="form-select" name="travel_country[]">
                                        <option value="">Select Country</option>
                                        @foreach($countries as $country)
                                            <option value="{{ $country }}">{{ $country }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">From Date</label>
                                    <input type="date" class="form-control" name="travel_from_date[]">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">To Date</label>
                                    <input type="date" class="form-control" name="travel_to_date[]">
                                </div>
                                <div class="col-md-2 d-flex align-items-end">
                                    <button type="button" class="btn btn-outline-danger" onclick="removeTravelEntry(this)">Remove</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button type="button" class="btn btn-outline-primary" onclick="addTravelEntry()" id="addTravelBtn">
                        <i class="bi bi-plus-circle"></i> Add Travel Entry
                    </button>
                    <script>
                        // Function to validate travel entry
                        function validateTravelEntry(entryElement) {
                            const country = entryElement.querySelector('select[name="travel_country[]"]').value;
                            const fromDate = entryElement.querySelector('input[name="travel_from_date[]"]').value;
                            const toDate = entryElement.querySelector('input[name="travel_to_date[]"]').value;
                            
                            return country && fromDate && toDate;
                        }

                        // Function to check if all travel entries are valid
                        function checkAllTravelEntriesValid() {
                            const entries = document.querySelectorAll('.travel-entry');
                            let allValid = true;
                            
                            entries.forEach(entry => {
                                if (!validateTravelEntry(entry)) {
                                    allValid = false;
                                }
                            });
                            
                            return allValid;
                        }

                        // Function to update add button state
                        function updateAddButtonState() {
                            const addBtn = document.getElementById('addTravelBtn');
                            if (checkAllTravelEntriesValid()) {
                                addBtn.disabled = false;
                                addBtn.classList.remove('btn-secondary');
                                addBtn.classList.add('btn-outline-primary');
                            } else {
                                addBtn.disabled = true;
                                addBtn.classList.remove('btn-outline-primary');
                                addBtn.classList.add('btn-secondary');
                            }
                        }

                        // Add travel entry function
                        function addTravelEntry() {
                            const container = document.getElementById('travel-container');
                            const travelCount = container.children.length;
                            
                            if (travelCount >= 10) {
                                alert('You can add up to 10 travel entries only.');
                                return;
                            }
                            
                            const travelEntry = document.createElement('div');
                            travelEntry.className = 'travel-entry border rounded p-3 mb-3';
                            travelEntry.innerHTML = `
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label">Country</label>
                                        <select class="form-select" name="travel_country[]">
                                            <option value="">Select Country</option>
                                            @foreach($countries as $country)
                                                <option value="{{ $country }}">{{ $country }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">From Date</label>
                                        <input type="date" class="form-control" name="travel_from_date[]">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">To Date</label>
                                        <input type="date" class="form-control" name="travel_to_date[]">
                                    </div>
                                    <div class="col-md-2 d-flex align-items-end">
                                        <button type="button" class="btn btn-outline-danger" onclick="removeTravelEntry(this)">Remove</button>
                                    </div>
                                </div>
                            `;
                            
                            container.appendChild(travelEntry);
                        }

                        // Remove travel entry function
                        function removeTravelEntry(button) {
                            button.closest('.travel-entry').remove();
                            updateAddButtonState();
                        }

                        // Add event listeners to existing travel entry fields
                        document.addEventListener('DOMContentLoaded', function() {
                            const entries = document.querySelectorAll('.travel-entry');
                            entries.forEach(entry => {
                                const countrySelect = entry.querySelector('select[name="travel_country[]"]');
                                const fromDateInput = entry.querySelector('input[name="travel_from_date[]"]');
                                const toDateInput = entry.querySelector('input[name="travel_to_date[]"]');
                                
                                countrySelect.addEventListener('change', updateAddButtonState);
                                fromDateInput.addEventListener('change', updateAddButtonState);
                                toDateInput.addEventListener('change', updateAddButtonState);
                            });
                            
                            updateAddButtonState();
                        });

                        function handleFileUpload(input) {
                            const file = input.files[0];
                            if (file) {
                                if (file.type !== 'application/pdf') {
                                    alert('Please select a PDF file only.');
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

                        function removePdf() {
                            document.getElementById('work_coverage_pdf').value = '';
                            document.getElementById('pdf-preview-container').style.display = 'none';
                            document.getElementById('pdf-preview').src = '';
                        }

                        function toggleVacationPeriodPdf() {
                            const vacationYes = document.getElementById('vacation_yes');
                            const pdfSection = document.getElementById('vacation-period-pdf-section');
                            const pdfPreviewContainer = document.getElementById('vacation-period-pdf-preview-container');
                            
                            if (vacationYes.checked) {
                                pdfSection.style.display = 'block';
                            } else {
                                pdfSection.style.display = 'none';
                                pdfPreviewContainer.style.display = 'none';
                                document.getElementById('vacation_period_pdf').value = '';
                                document.getElementById('vacation-period-pdf-preview').src = '';
                            }
                        }

                        function handleVacationPeriodFileUpload(input) {
                            const file = input.files[0];
                            if (file) {
                                if (file.type !== 'application/pdf') {
                                    alert('Please select a PDF file only.');
                                    input.value = '';
                                    return;
                                }
                                
                                const reader = new FileReader();
                                reader.onload = function(e) {
                                    const pdfPreview = document.getElementById('vacation-period-pdf-preview');
                                    const container = document.getElementById('vacation-period-pdf-preview-container');
                                    pdfPreview.src = e.target.result;
                                    container.style.display = 'block';
                                };
                                reader.readAsDataURL(file);
                            }
                        }

                        function removeVacationPeriodPdf() {
                            document.getElementById('vacation_period_pdf').value = '';
                            document.getElementById('vacation-period-pdf-preview-container').style.display = 'none';
                            document.getElementById('vacation-period-pdf-preview').src = '';
                        }

                        // Initialize vacation period PDF section on page load
                        document.addEventListener('DOMContentLoaded', function() {
                            toggleVacationPeriodPdf();
                        });

                        // Draft functionality
                        function saveDraft() {
                            if (confirm('Save this as a draft? You can continue editing later.')) {
                                document.getElementById('save_as_draft').value = '1';
                                console.log('Saving as draft, save_as_draft value:', document.getElementById('save_as_draft').value);
                                document.getElementById('leave-form').submit();
                            }
                        }

                        // Direct submission (no draft)
                        function submitDirectly() {
                            if (confirm('Are you sure you want to submit this application? This action cannot be undone.')) {
                                document.getElementById('save_as_draft').value = '0';
                                console.log('Submitting directly, save_as_draft value:', document.getElementById('save_as_draft').value);
                                
                                // Set leave type to "Vacation Leave" before submitting
                                const leaveTypeSelect = document.getElementById('leave_type');
                                if (leaveTypeSelect) {
                                    leaveTypeSelect.value = 'Vacation Leave';
                                }
                                
                                document.getElementById('leave-form').submit();
                            }
                        }

                        // Prevent accidental form submission without proper draft setting
                        document.getElementById('leave-form').addEventListener('submit', function(e) {
                            const saveAsDraft = document.getElementById('save_as_draft').value;
                            console.log('Form submission - save_as_draft value:', saveAsDraft);
                            
                            // If save_as_draft is not set, prevent submission
                            if (saveAsDraft === '') {
                                e.preventDefault();
                                alert('Please use either "Save Draft" or "Submit Application" button.');
                                return false;
                            }
                        });

                        function cancelApplication() {
                            if (confirm('Are you sure you want to cancel? All unsaved changes will be lost.')) {
                                window.location.href = '{{ route("public_leaves.index", ["employeeNo" => $employeeNo]) }}';
                            }
                        }
                    </script>
                </fieldset>
                <fieldset class="leave-section">
                    <legend>Record of previous Vacation leave taken during the current Academic year (if any)</legend>
                    <div class="col-12">
                        @if(!empty($previousOverseasTravels))
                            <div class="mb-2">
                                <ul class="list-group">
                                    @foreach($previousOverseasTravels as $record)
                                        <li class="list-group-item">
                                            <strong>Country:</strong> {{ $record['country'] }}<br>
                                            <strong>From:</strong> {{ \Carbon\Carbon::parse($record['from_datetime'])->format('Y-m-d H:i') }}<br>
                                            <strong>To:</strong> {{ \Carbon\Carbon::parse($record['to_datetime'])->format('Y-m-d H:i') }}
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif


                       
                    
                    
                    </div>
                </fieldset>
                <fieldset class="leave-section">
                    <legend>Arrangements made to cover the applicant's work during the period of leave</legend>
                    <div class="row g-3">
                        <div class="col-12">
                            <label for="work_coverage_pdf" class="form-label">Please Upload Document</label>
                            <small class="form-text text-muted d-block mb-2">Note: Only PDF files can be uploaded</small>
                            <input type="file" class="form-control" id="work_coverage_pdf" name="work_coverage_pdf" accept=".pdf" onchange="handleFileUpload(this)">
                            @error('work_coverage_pdf')<div class="text-danger">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12" id="pdf-preview-container" style="display: none;">
                            <div class="card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0">Uploaded PDF Preview</h6>
                                    <button type="button" class="btn btn-danger btn-sm" onclick="removePdf()">Remove PDF</button>
                                </div>
                                <div class="card-body">
                                    <iframe id="pdf-preview" width="100%" height="400" style="border: 1px solid #ddd;"></iframe>
                                </div>
                            </div>
                        </div>
                    </div>
                </fieldset>
                <fieldset class="leave-section">
                    <legend>Applicant’s Declaration</legend>
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="declaration_check" required>
                        <label class="form-check-label" for="declaration_check">
                            I undersigned certify that the details provided in this form are accurate and the requested vacation leave fall/ does not fall within the faculty's academic calendar. Time table and relevant documents are attached.
                        </label>
                    </div>
                </fieldset>
                <div class="row g-3 mt-4">
                    <div class="col-md-3">
                        <button type="button" class="btn btn-outline-danger w-100 d-flex align-items-center justify-content-center gap-2" onclick="cancelApplication()">
                            <i class="bi bi-x-circle"></i> Cancel
                        </button>
                    </div>
                    <div class="col-md-3">
                        <button type="button" class="btn btn-secondary w-100 d-flex align-items-center justify-content-center gap-2" onclick="saveDraft()">
                            <i class="bi bi-save"></i> Save Draft
                        </button>
                    </div>
                    <div class="col-md-6">
                        <button type="submit" class="btn btn-success w-100 d-flex align-items-center justify-content-center gap-2" onclick="submitDirectly()">
                            <i class="bi bi-send"></i> Submit Application
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsectiony