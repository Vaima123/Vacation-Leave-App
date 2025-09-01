<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;
use App\Models\Leave;
use App\Models\Employee;
use App\Models\LeaveTravel;
use App\Models\VacationLeave;
use App\Services\ReferenceNumberService;
use App\Services\ProcessStateService;
use Carbon\Carbon;

class PublicLeaveController extends Controller
{
    public function index(string $employeeNo)
    {
        // Ensure employee exists
        $employee = DB::table('employees')->where('employee_no', $employeeNo)->first();
        if (!$employee) {
            return redirect()->back()->with('error', 'Employee not found');
        }

        // Get all vacation leave requests for this employee
        $requests = DB::table('vacation_leave_requests')
            ->where('employee_no', $employeeNo)
            ->orderBy('created_at', 'desc')
            ->get();

        // Get mirror data if any exists (for approval status)
        $leaves = collect(); // Empty collection for now since we're not mirroring

        return view('leaves.personal_index', [
            'employeeNo' => $employeeNo,
            'requests' => $requests,
            'leaves' => $leaves,
        ]);
    }

    public function show(string $employeeNo, int $id)
    {
        // Load the specific vacation leave request for this employee with relationships
        $leaveApplication = VacationLeave::with(['employee', 'department', 'faculty', 'travels'])
            ->where('id', $id)
            ->where('employee_no', $employeeNo)
            ->first();

        if (!$leaveApplication) {
            return redirect()->route('public_leaves.index', ['employeeNo' => $employeeNo])
                ->with('error', 'Request not found');
        }

        return view('leaves.comprehensive_show', compact('leaveApplication'));
    }

    public function create(string $employeeNo)
    {
        // Read personal details from leaves_db.employees and related tables
        $employee = DB::table('employees')->where('employee_no', $employeeNo)->first();
        if (!$employee) {
            return redirect()->back()->with('error', 'Employee not found');
        }

        $designation = DB::table('designations')->where('id', $employee->designation_id)->value('designation_name');
        $faculty = DB::table('faculties')->where('id', $employee->faculty_id)->value('faculty_name');
        $department = DB::table('departments')->where('id', $employee->department_id)->value('department_name');

        $prefilledData = [
            'employee_id' => $employee->employee_no,
            'applicant_name' => trim(($employee->initials ?? '').' '.($employee->last_name ?? '')),
            'designation' => $designation,
            'department' => $department,
            'faculty' => $faculty,
            'mobile' => $employee->mobile_no,
            'email' => $employee->email, // optional in view
        ];

        // Check if there's an existing draft for this employee
        $existingDraft = DB::table('vacation_leave_requests')
            ->where('employee_no', $employeeNo)
            ->where('status', 'draft')
            ->first();

        if ($existingDraft) {
            // If draft exists, redirect to edit it
            return redirect()->route('public_leaves.edit', ['employeeNo' => $employeeNo, 'id' => $existingDraft->id])
                ->with('info', 'Existing draft found. You can continue editing.');
        }

        // Generate unique reference number for new application
        $referenceNumber = ReferenceNumberService::generateReferenceNumber(
            $employeeNo,
            $employee->department_id,
            $employee->faculty_id
        );

        // Countries list (from countries table if available, otherwise fallback list)
        try {
            $countries = DB::table('countries')->orderBy('name')->pluck('name');
            if ($countries->isEmpty()) {
                $countries = collect(['Sri Lanka','India','United Kingdom','United States','Australia','Canada']);
            }
        } catch (\Throwable $e) {
            $countries = collect(['Sri Lanka','India','United Kingdom','United States','Australia','Canada']);
        }

        // Previous travels not required for now
        $previousOverseasTravels = [];

        $employeeNoVar = $employeeNo;
        return view('leaves.create', [
            'prefilledData' => $prefilledData,
            'countries' => $countries,
            'previousOverseasTravels' => $previousOverseasTravels,
            'employeeNo' => $employeeNoVar,
            'referenceNumber' => $referenceNumber,
        ]);
    }

    /**
     * Show the form for editing a draft leave request.
     */
    public function edit(string $employeeNo, int $id)
    {
        // Load the specific draft for this employee
        $employee = DB::table('employees')->where('employee_no', $employeeNo)->first();
        if (!$employee) {
            return redirect()->back()->with('error', 'Employee not found');
        }

        $requestRow = DB::table('vacation_leave_requests')
            ->where('id', $id)
            ->where('employee_no', $employeeNo)
            ->whereIn('status', ['draft', 'submitted'])
            ->whereIn('process_state', ['editing', 'returned_edit'])
            ->first();

        if (!$requestRow) {
            return redirect()->route('public_leaves.index', ['employeeNo' => $employeeNo])
                ->with('error', 'Application not found or not editable');
        }

        // Load travel data
        $travelRows = DB::table('vacation_leaves_travels')
            ->where('vacation_leave_id', $requestRow->id)
            ->orderBy('id')
            ->get();

        $designation = DB::table('designations')->where('id', $employee->designation_id)->value('designation_name');
        $faculty = DB::table('faculties')->where('id', $employee->faculty_id)->value('faculty_name');
        $department = DB::table('departments')->where('id', $employee->department_id)->value('department_name');

        $prefilledData = [
            'employee_id' => $employee->employee_no,
            'applicant_name' => trim(($employee->initials ?? '').' '.($employee->last_name ?? '')),
            'designation' => $designation,
            'department' => $department,
            'faculty' => $faculty,
            'mobile' => $employee->mobile_no,
            'email' => $employee->email,
        ];

        // Countries list
        try {
            $countries = DB::table('countries')->orderBy('name')->pluck('name');
            if ($countries->isEmpty()) {
                $countries = collect(['Sri Lanka','India','United Kingdom','United States','Australia','Canada']);
            }
        } catch (\Throwable $e) {
            $countries = collect(['Sri Lanka','India','United Kingdom','United States','Australia','Canada']);
        }

        // Check if this is a rejected application
        $isRejected = $requestRow->process_state === 'returned_edit';

        return view('leaves.edit', [
            'employeeNo' => $employeeNo,
            'requestRow' => $requestRow,
            'prefilledData' => $prefilledData,
            'countries' => $countries,
            'travelRows' => $travelRows,
            'isRejected' => $isRejected,
        ]);
    }

    /**
     * Update a draft leave request.
     */
    public function update(Request $request, string $employeeNo, int $id)
    {
        // Check if this is a draft save or final submission
        $isDraft = $request->has('save_as_draft');
        
        // Define validation rules based on whether it's a draft or final submission
        $rules = [
            'reference_number' => 'required|string|max:20',
            'leave_type' => $isDraft ? 'nullable|string|max:255' : 'required|string|max:255',
            'commencement_date' => $isDraft ? 'nullable|date' : 'required|date',
            'completion_date' => $isDraft ? 'nullable|date|after_or_equal:commencement_date' : 'required|date|after_or_equal:commencement_date',
            'falls_within_vacation_period' => $isDraft ? 'nullable|boolean' : 'required|boolean',
            'purpose_remarks' => 'nullable|string',
            'vacation_period_pdf' => 'nullable|file|mimes:pdf|max:10240',
            'work_coverage_pdf' => 'nullable|file|mimes:pdf|max:10240',
            'travel_country' => 'nullable|array',
            'travel_country.*' => 'nullable|string|max:255',
            'travel_from_date' => 'nullable|array',
            'travel_from_date.*' => 'nullable|date',
            'travel_to_date' => 'nullable|array',
            'travel_to_date.*' => 'nullable|date|after_or_equal:travel_from_date.*',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Get employee data
        $employee = DB::table('employees')->where('employee_no', $employeeNo)->first();

        if (!$employee) {
            return redirect()->route('public_leaves.index', ['employeeNo' => $employeeNo])
                ->with('error', 'Employee not found');
        }

        // Verify the application exists and belongs to this employee
        $existingApplication = DB::table('vacation_leave_requests')
            ->where('id', $id)
            ->where('employee_no', $employeeNo)
            ->whereIn('status', ['draft', 'submitted'])
            ->whereIn('process_state', ['editing', 'returned_edit'])
            ->first();

        if (!$existingApplication) {
            return redirect()->route('public_leaves.index', ['employeeNo' => $employeeNo])
                ->with('error', 'Application not found or not editable');
        }

        // Handle file uploads
        $vacationPeriodPath = $existingApplication->vacation_period_pdf;
        if ($request->hasFile('vacation_period_pdf')) {
            $f = $request->file('vacation_period_pdf');
            $vacationPeriodPath = $f->storeAs('vacation_period_pdfs', 'vacation_'.$employeeNo.'_'.time().'.pdf', 'public');
        }

        $workCoveragePath = $existingApplication->work_coverage_pdf;
        if ($request->hasFile('work_coverage_pdf')) {
            $f = $request->file('work_coverage_pdf');
            $workCoveragePath = $f->storeAs('work_coverage_pdfs', 'coverage_'.$employeeNo.'_'.time().'.pdf', 'public');
        }

        // Determine process state based on submission type
        $processState = $isDraft ? ProcessStateService::EDITING : ProcessStateService::PROCESS_IN_MA;
        
        // Update the application
        DB::table('vacation_leave_requests')
            ->where('id', $id)
            ->update([
                'leave_type' => $isDraft ? ($request->leave_type ?? 'Vacation Leave') : 'Vacation Leave',
                'department_id' => $employee->department_id,
                'faculty_id' => $employee->faculty_id,
                'commencement_date' => $request->commencement_date,
                'completion_date' => $request->completion_date,
                'falls_within_vacation_period' => (int) $request->boolean('falls_within_vacation_period'),
                'purpose_remarks' => $request->purpose_remarks,
                'vacation_period_pdf' => $vacationPeriodPath,
                'work_coverage_pdf' => $workCoveragePath,
                'status' => $isDraft ? 'draft' : 'submitted',
                'process_state' => $processState,
                'updated_at' => now(),
            ]);

        // If it's a final submission, update the process state to trigger timestamps
        if (!$isDraft) {
            ProcessStateService::updateProcessState($id, ProcessStateService::PROCESS_IN_MA);
        }

        // Update travel entries (delete existing and insert new)
        DB::table('vacation_leaves_travels')->where('vacation_leave_id', $id)->delete();
        
        if (is_array($request->travel_country)) {
            foreach ($request->travel_country as $i => $country) {
                $from = $request->travel_from_date[$i] ?? null;
                $to = $request->travel_to_date[$i] ?? null;
                if ($country && $from && $to) {
                    DB::table('vacation_leaves_travels')->insert([
                        'vacation_leave_id' => $id,
                        'country' => $country,
                        'from_date' => $from,
                        'to_date' => $to,
                        'overseas_travel_instruction' => $request->overseas_travel_instruction,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }

        $message = $isDraft ? 'Draft updated successfully.' : 'Leave application resubmitted successfully.';
        return redirect()->route('public_leaves.index', ['employeeNo' => $employeeNo])
            ->with('success', $message);
    }

    public function store(Request $request, string $employeeNo)
    {
        // Check if this is a draft save or final submission
        $isDraft = $request->has('save_as_draft');
        
        // Define validation rules based on whether it's a draft or final submission
        $rules = [
            'reference_number' => 'required|string|max:20',
            'leave_type' => $isDraft ? 'nullable|string|max:255' : 'required|string|max:255',
            'commencement_date' => $isDraft ? 'nullable|date' : 'required|date',
            'completion_date' => $isDraft ? 'nullable|date|after_or_equal:commencement_date' : 'required|date|after_or_equal:commencement_date',
            'falls_within_vacation_period' => $isDraft ? 'nullable|boolean' : 'required|boolean',
            'purpose_remarks' => 'nullable|string',
            'vacation_period_pdf' => 'nullable|file|mimes:pdf|max:10240',
            'work_coverage_pdf' => 'nullable|file|mimes:pdf|max:10240',
            'travel_country' => 'nullable|array',
            'travel_country.*' => 'nullable|string|max:255',
            'travel_from_date' => 'nullable|array',
            'travel_from_date.*' => 'nullable|date',
            'travel_to_date' => 'nullable|array',
            'travel_to_date.*' => 'nullable|date|after_or_equal:travel_from_date.*',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $employee = DB::table('employees')->where('employee_no', $employeeNo)->first();
        if (!$employee) {
            return redirect()->back()->with('error', 'Employee not found');
        }

        // Files stored to public disk.
        $vacationPeriodPath = null;
        if ($request->hasFile('vacation_period_pdf')) {
            $f = $request->file('vacation_period_pdf');
            $vacationPeriodPath = $f->storeAs('vacation_period_pdfs', 'vacation_'.$employeeNo.'_'.time().'.pdf', 'public');
        }
        $workCoveragePath = null;
        if ($request->hasFile('work_coverage_pdf')) {
            $f = $request->file('work_coverage_pdf');
            $workCoveragePath = $f->storeAs('work_coverage_pdfs', 'coverage_'.$employeeNo.'_'.time().'.pdf', 'public');
        }

        // Determine process state based on submission type
        $processState = $isDraft ? ProcessStateService::EDITING : ProcessStateService::PROCESS_IN_MA;
        
        // Insert into Vacation Leave Requested table
        $vacationLeaveId = DB::table('vacation_leave_requests')->insertGetId([
            'reference_number' => $request->reference_number,
            'employee_no' => $employeeNo,
            'department_id' => $employee->department_id,
            'faculty_id' => $employee->faculty_id,
            'leave_type' => $isDraft ? ($request->leave_type ?? 'Vacation Leave') : 'Vacation Leave',
            'commencement_date' => $request->commencement_date,
            'completion_date' => $request->completion_date,
            'falls_within_vacation_period' => (int) $request->boolean('falls_within_vacation_period'),
            'purpose_remarks' => $request->purpose_remarks,
            'vacation_period_pdf' => $vacationPeriodPath,
            'work_coverage_pdf' => $workCoveragePath,
            'status' => $isDraft ? 'draft' : 'submitted',
            'process_state' => $processState,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // If it's a final submission, update the process state to trigger timestamps
        if (!$isDraft) {
            ProcessStateService::updateProcessState($vacationLeaveId, ProcessStateService::PROCESS_IN_MA);
        }

        // Save travel entries
        if (is_array($request->travel_country)) {
            foreach ($request->travel_country as $i => $country) {
                $from = $request->travel_from_date[$i] ?? null;
                $to = $request->travel_to_date[$i] ?? null;
                if ($country && $from && $to) {
                    DB::table('vacation_leaves_travels')->insert([
                        'vacation_leave_id' => $vacationLeaveId,
                        'country' => $country,
                        'from_date' => $from,
                        'to_date' => $to,
                        'overseas_travel_instruction' => $request->overseas_travel_instruction,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }

        // No mirroring into internal approval tables
        $message = $isDraft ? 'Draft saved successfully. You can continue editing later.' : 'Vacation leave submitted successfully.';
        return redirect()->route('public_leaves.index', ['employeeNo' => $employeeNo])
            ->with('success', $message);
    }
}


