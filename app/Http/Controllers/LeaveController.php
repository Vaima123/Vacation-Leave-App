<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;

use App\Models\Leave;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth; // Import Auth facade
use Illuminate\Validation\Rule;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use App\Models\Country;

class LeaveController extends Controller
{
    // Constructor to apply middleware
    public function __construct()
    {
        // All methods in this controller require authentication using the 'employee' guard.
        // The 'middleware()' method is provided by the 'Controller' base class.
        $this->middleware('auth:employee');

        // You can add more specific middleware for roles/permissions here if needed.
        // For example: $this->middleware('can:manage-leaves')->except(['index', 'show']);
    }

    // --- AUTHENTICATION & ROLE MANAGEMENT HELPER METHODS ---
    // These helper methods retrieve information directly from the authenticated user.

    private function getCurrentRole()
    {
        // Get the authenticated employee instance.
        $employee = Auth::guard('employee')->user();
        if (!$employee) {
            // This fallback should ideally not be hit if 'auth:employee' middleware is working correctly.
            Log::warning('No authenticated employee found in getCurrentRole');
            return 'Guest';
        }

        // Map the employee's designation to a role string for display and logic.
        switch ($employee->designation) {
            case 'MA': return 'MA';
            case 'HOD': return 'HOD';
            case 'Dean': return 'Dean';
            case 'VC': return 'VC';
            // Registrar and Bursar are no longer part of the main approval path,
            // but their roles might still exist for viewing summaries.
            case 'Registrar': return 'Registrar';
            case 'Bursar': return 'Bursar';
            // Default role for any other designation not explicitly listed as an approver.
            default: return 'Applicant';
        }
    }

    private function getCurrentEmployeeId()
    {
        // Get the ID of the currently authenticated employee.
        $employeeId = Auth::guard('employee')->id();
        Log::info('Current employee ID retrieved', ['employee_id' => $employeeId]);
        return $employeeId;
    }

    // --- MAIN APPLICATION LOGIC ---

    /**
     * Display a listing of the leave applications, with category filtering and role-based visibility.
     */
    public function index(Request $request)
    {
        try {
            Log::info('Leave index method called', [
                'request_data' => $request->all(),
                'user_agent' => $request->userAgent(),
                'ip' => $request->ip()
            ]);

            $currentRole = $this->getCurrentRole();
            $currentEmployeeId = $this->getCurrentEmployeeId();
            
            Log::info('User authentication details', [
                'currentRole' => $currentRole,
                'currentEmployeeId' => $currentEmployeeId,
                'authenticated_user' => Auth::guard('employee')->user() ? Auth::guard('employee')->user()->toArray() : 'null'
            ]);
            
            // Start a query to retrieve Leave applications, eager-loading the associated employee.
            $query = Leave::with('employee');

            // Apply category filter if provided in the request and is a valid category.
            if ($request->has('category') && in_array($request->category, ['Academic', 'Executive Officer', 'Academic Support'])) {
                $query->where('category', $request->category);
                Log::info('Category filter applied', ['category' => $request->category]);
            }

            // Apply role-based filtering for the main index view.
            if ($currentRole === 'Applicant') {
                // Applicants can only see their own leave applications.
                $query->where('employee_id', $currentEmployeeId);
                Log::info('Applicant filter applied', ['employee_id' => $currentEmployeeId]);
            }
            // MA, HOD, Dean, VC, Registrar, Bursar can see all leaves by default in this view.
            // More granular permissions would require a dedicated role/permission package.

            // Order the results by creation date in descending order.
            $leaves = $query->orderBy('created_at', 'desc')->get();
            $selectedCategory = $request->category ?? null; // Keep track of selected category for UI highlighting.

            // Log the query results for debugging
            Log::info('Leave index query results:', [
                'currentRole' => $currentRole,
                'currentEmployeeId' => $currentEmployeeId,
                'leavesCount' => $leaves->count(),
                'selectedCategory' => $selectedCategory,
                'leaves_data' => $leaves->toArray()
            ]);

            // Get countries for the dropdown
            $countries = Country::orderBy('name')->pluck('name');
            Log::info('Countries loaded for dropdown', ['count' => $countries->count()]);

            // Get previous overseas travels for the current employee in the current academic year
            $currentYear = now()->year;
            $academicYearStart = now()->startOfYear();
            $academicYearEnd = now()->endOfYear();
            
            $previousOverseasTravels = [];
            if ($currentRole === 'Applicant') {
                $previousLeaves = Leave::where('employee_id', $currentEmployeeId)
                    ->where('vc_status', 'approved')
                    ->whereBetween('commencement_date', [$academicYearStart, $academicYearEnd])
                    ->with(['travels'])
                    ->get();
                    
                foreach ($previousLeaves as $prevLeave) {
                    foreach ($prevLeave->travels as $travel) {
                        $previousOverseasTravels[] = [
                            'leave_id' => $prevLeave->id,
                            'country' => $travel->country,
                            'from_datetime' => $travel->from_datetime,
                            'to_datetime' => $travel->to_datetime,
                        ];
                    }
                }
                
                Log::info('Previous overseas travels loaded', [
                    'employee_id' => $currentEmployeeId,
                    'travels_count' => count($previousOverseasTravels)
                ]);
            }

            // Pass the data to the view.
            return view('leaves.index', compact('leaves', 'currentRole', 'selectedCategory', 'countries', 'previousOverseasTravels'));
        } catch (\Exception $e) {
            Log::error('Error in leave index method:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all()
            ]);
            return redirect()->back()->with('error', 'An error occurred while loading the leave applications.');
        }
    }

    /**
     * Show the form for creating a new leave application.
     */
    public function create()
    {
        try {
            Log::info('Leave create form accessed');
            
            $authenticatedEmployee = Auth::guard('employee')->user();
            if (!$authenticatedEmployee) {
                Log::error('No authenticated employee found in create method');
                return redirect()->route('login')->with('error', 'Please log in to create a leave application.');
            }

            Log::info('Authenticated employee details', [
                'employee_id' => $authenticatedEmployee->id,
                'employee_data' => $authenticatedEmployee->toArray()
            ]);

            // Pre-fill the form with the authenticated employee's information.
            $prefilledData = [
                'employee_id' => $authenticatedEmployee->employee_id,
                'applicant_name' => $authenticatedEmployee->full_name,
                'designation' => $authenticatedEmployee->designation,
                'department' => $authenticatedEmployee->department,
                'faculty' => $authenticatedEmployee->faculty,
                'mobile' => $authenticatedEmployee->mobile_number,
                'email' => $authenticatedEmployee->email,
                'category' => $authenticatedEmployee->category,
            ];

            Log::info('Prefilled data prepared', ['prefilledData' => $prefilledData]);

            // Get countries for the dropdown
            $countries = Country::orderBy('name')->pluck('name');
            Log::info('Countries loaded for create form', ['count' => $countries->count()]);

            // Get previous overseas travels for the current employee in the current academic year
            $currentYear = now()->year;
            $academicYearStart = now()->startOfYear();
            $academicYearEnd = now()->endOfYear();
            
            $previousOverseasTravels = [];
            $previousLeaves = Leave::where('employee_id', $authenticatedEmployee->id)
                ->where('vc_status', 'approved')
                ->whereBetween('commencement_date', [$academicYearStart, $academicYearEnd])
                ->with(['travels'])
                ->get();
                
            foreach ($previousLeaves as $prevLeave) {
                foreach ($prevLeave->travels as $travel) {
                    $previousOverseasTravels[] = [
                        'leave_id' => $prevLeave->id,
                        'country' => $travel->country,
                        'from_datetime' => $travel->from_datetime,
                        'to_datetime' => $travel->to_datetime,
                    ];
                }
            }

            Log::info('Previous overseas travels loaded for create form', [
                'employee_id' => $authenticatedEmployee->id,
                'travels_count' => count($previousOverseasTravels)
            ]);

            // Pass the pre-filled data and countries to the view.
            return view('leaves.create', compact('prefilledData', 'countries', 'previousOverseasTravels'));
        } catch (\Exception $e) {
            Log::error('Error in leave create method:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->back()->with('error', 'An error occurred while loading the leave application form.');
        }
    }

    /**
     * Store a newly created leave application in storage.
     */
    public function store(Request $request)
    {
        try {
            Log::info('Leave store method called', [
                'request_data' => $request->all(),
                'files' => $request->allFiles(),
                'user_agent' => $request->userAgent(),
                'ip' => $request->ip()
            ]);

            // Get the authenticated employee
            $authenticatedEmployee = Auth::guard('employee')->user();
            if (!$authenticatedEmployee) {
                Log::error('No authenticated employee found in store method');
                return redirect()->route('login')->with('error', 'Please log in to submit a leave application.');
            }

            Log::info('Authenticated employee for leave submission', [
                'employee_id' => $authenticatedEmployee->id,
                'employee_data' => $authenticatedEmployee->toArray()
            ]);

            // Validate the request data
            $validatedData = $request->validate([
                'leave_type' => 'required|string|max:255',
                'commencement_date' => 'required|date|after_or_equal:today',
                'completion_date' => 'required|date|after_or_equal:commencement_date',
                'falls_within_vacation_period' => 'required|boolean',
                'purpose_remarks' => 'nullable|string',
                'travel_country' => 'nullable|array',
                'travel_country.*' => 'nullable|string|max:255',
                'travel_from_datetime' => 'nullable|array',
                'travel_from_datetime.*' => 'nullable|date',
                'travel_to_datetime' => 'nullable|array',
                'travel_to_datetime.*' => 'nullable|date|after_or_equal:travel_from_datetime.*',
                'previous_leave_records' => 'nullable|string',
                'vacation_period_pdf' => 'nullable|file|mimes:pdf|max:10240', // 10MB max
                'work_coverage_pdf' => 'nullable|file|mimes:pdf|max:10240', // 10MB max
                'teaching_cover_person' => 'nullable|string|max:255',
                'administrative_cover_person' => 'nullable|string|max:255',
                'other_cover_person' => 'nullable|string|max:255',
            ]);

            Log::info('Request validation passed', ['validatedData' => $validatedData]);

            // Replace the `employee_id` string from the form with the actual foreign key ID from the authenticated employee.
            $validatedData['employee_id'] = $authenticatedEmployee->id;

            // Calculate the duration of the leave in months and days.
            $commencementDate = Carbon::parse($validatedData['commencement_date']);
            $completionDate = Carbon::parse($validatedData['completion_date']);
            $diff = $commencementDate->diff($completionDate);
            $validatedData['duration_months'] = $diff->y * 12 + $diff->m;
            $validatedData['duration_days'] = $diff->d;

            Log::info('Leave duration calculated', [
                'commencement_date' => $validatedData['commencement_date'],
                'completion_date' => $validatedData['completion_date'],
                'duration_months' => $validatedData['duration_months'],
                'duration_days' => $validatedData['duration_days']
            ]);

            // Automatically set the applicant's declaration date to the current time.
            $validatedData['applicant_declaration_date'] = Carbon::now();

            // Set draft status to submitted
            $validatedData['draft_status'] = 'submitted';

            // Initial status for MA
            $validatedData['ma_status'] = 'pending';
            // Allow MA to edit applicant data initially.
            $validatedData['ma_can_edit_applicant_data'] = true;

            // --- Self-Approval Skipping Logic & Custom Paths ---
            // Academic Staff (Default Path): MA -> HOD -> Dean -> VC
            // HOD Applicant Path: MA -> Dean -> VC
            // Dean Applicant Path: MA -> HOD -> VC
            // MA Applicant Path: MA -> HOD -> Dean -> VC (MA's own leave follows the full path)

            if ($authenticatedEmployee->designation === 'HOD') {
                // If HOD is the applicant, HOD approval is skipped.
                $validatedData['hod_status'] = 'skipped';
                $validatedData['hod_remarks'] = 'Auto-skipped: HOD is the applicant.';
                $validatedData['hod_date'] = Carbon::now();
                $validatedData['hod_signature_name'] = $authenticatedEmployee->full_name;
                Log::info('HOD approval auto-skipped', ['employee_id' => $authenticatedEmployee->id]);
            } elseif ($authenticatedEmployee->designation === 'Dean') {
                // If Dean is the applicant, Dean approval is skipped.
                $validatedData['dean_status'] = 'skipped';
                $validatedData['dean_remarks'] = 'Auto-skipped: Dean is the applicant.';
                $validatedData['dean_date'] = Carbon::now();
                $validatedData['dean_signature_name'] = $authenticatedEmployee->full_name;
                Log::info('Dean approval auto-skipped', ['employee_id' => $authenticatedEmployee->id]);
            }

            // Handle PDF file upload for vacation period
            if ($request->hasFile('vacation_period_pdf')) {
                $pdfFile = $request->file('vacation_period_pdf');
                $pdfName = 'vacation_period_' . time() . '_' . $authenticatedEmployee->employee_id . '.' . $pdfFile->getClientOriginalExtension();
                $pdfPath = $pdfFile->storeAs('vacation_period_pdfs', $pdfName, 'public');
                $validatedData['vacation_period_pdf'] = $pdfPath;
                Log::info('Vacation period PDF uploaded', [
                    'original_name' => $pdfFile->getClientOriginalName(),
                    'stored_path' => $pdfPath,
                    'size' => $pdfFile->getSize()
                ]);
            }

            // Handle PDF file upload for work coverage arrangements
            if ($request->hasFile('work_coverage_pdf')) {
                $pdfFile = $request->file('work_coverage_pdf');
                $pdfName = 'work_coverage_' . time() . '_' . $authenticatedEmployee->employee_id . '.' . $pdfFile->getClientOriginalExtension();
                $pdfPath = $pdfFile->storeAs('work_coverage_pdfs', $pdfName, 'public');
                $validatedData['work_coverage_pdf'] = $pdfPath;
                Log::info('Work coverage PDF uploaded', [
                    'original_name' => $pdfFile->getClientOriginalName(),
                    'stored_path' => $pdfPath,
                    'size' => $pdfFile->getSize()
                ]);
            }

            // Log the validated data before creating
            Log::info('Validated data before creating leave:', $validatedData);

            // Remove travel fields before creating the Leave record
            unset(
                $validatedData['travel_country'],
                $validatedData['travel_from_datetime'],
                $validatedData['travel_to_datetime']
            );

            // Create the new Leave record in the database.
            $leave = Leave::create($validatedData);
            Log::info('Leave record created successfully', [
                'leave_id' => $leave->id,
                'leave_data' => $leave->toArray()
            ]);

            // Save multiple travel entries if provided and all fields are filled
            if (!empty($request->travel_country) && is_array($request->travel_country)) {
                $travelEntriesCreated = 0;
                foreach ($request->travel_country as $i => $country) {
                    $from = $request->travel_from_datetime[$i] ?? null;
                    $to = $request->travel_to_datetime[$i] ?? null;
                    // Only save if all fields are filled
                    if ($country && $from && $to) {
                        $travel = $leave->travels()->create([
                            'country' => $country,
                            'from_datetime' => $from,
                            'to_datetime' => $to,
                        ]);
                        $travelEntriesCreated++;
                        Log::info('Travel entry created', [
                            'leave_id' => $leave->id,
                            'travel_id' => $travel->id,
                            'country' => $country,
                            'from_datetime' => $from,
                            'to_datetime' => $to
                        ]);
                    }
                }
                Log::info('Travel entries processing completed', [
                    'leave_id' => $leave->id,
                    'total_entries' => count($request->travel_country),
                    'entries_created' => $travelEntriesCreated
                ]);
            }

            // Log the created leave for debugging
            Log::info('Leave created successfully:', $leave->toArray());

            // Redirect the applicant directly to the newly created application's details page.
            return redirect()->route('leaves.show', $leave->id)->with('success', 'Leave application submitted successfully!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation error in store method:', [
                'errors' => $e->errors(),
                'request_data' => $request->all()
            ]);
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            Log::error('Error in store method:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all()
            ]);
            return redirect()->back()->with('error', 'An error occurred while submitting the leave application.')->withInput();
        }
    }

    /**
     * Display the specified leave application.
     */
    public function show(Leave $leave)
    {
        try {
            $currentRole = $this->getCurrentRole();
            $authenticatedEmployeeId = Auth::guard('employee')->id();
            $authenticatedEmployee = Auth::guard('employee')->user();

            // Debug: Log authentication info and leave data
            Log::info('Show method debug:', [
                'leaveId' => $leave->id,
                'currentRole' => $currentRole,
                'authenticatedEmployeeId' => $authenticatedEmployeeId,
                'leaveEmployeeId' => $leave->employee_id,
                'authenticatedEmployeeDesignation' => $authenticatedEmployee->designation ?? 'null',
                'authenticatedEmployeeName' => $authenticatedEmployee->full_name ?? 'null',
                'leaveData' => $leave->toArray()
            ]);

            // If the current user is an 'Applicant', ensure they can only view their own leave applications.
            if ($currentRole === 'Applicant' && $leave->employee_id !== $authenticatedEmployeeId) {
                return redirect()->route('leaves.index')->with('error', 'You are not authorized to view this leave application.');
            }

            // Eager load the employee and travels relationships to avoid N+1 queries and ensure data is available
            $leave->load(['employee', 'travels']);

            // Debug: Log the leave data being passed to the view
            Log::info('Leave data for view after loading employee:', $leave->toArray());

            // Pass the leave application and the current user's role to the view.
            return view('leaves.show', compact('leave', 'currentRole'));
        } catch (\Exception $e) {
            Log::error('Error in show method:', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return redirect()->route('leaves.index')->with('error', 'An error occurred while loading the leave application.');
        }
    }

    /**
     * Show the form for editing the specified leave application.
     * This is primarily for MA to edit initial applicant data under specific conditions.
     */
    public function edit(Leave $leave)
    {
        try {
            $currentRole = $this->getCurrentRole();

            // Allow MA or the original applicant to access the edit form if editing is allowed
            if (
                $leave->ma_can_edit_applicant_data &&
                (
                    $currentRole === 'MA' ||
                    (Auth::guard('employee')->id() === $leave->employee_id)
                )
            ) {
                // Load the travels relationship
                $leave->load('travels');
                
                // Get countries for the dropdown
                $countries = Country::orderBy('name')->pluck('name');
                
                // Get previous overseas travels for the current employee in the current academic year
                $currentYear = now()->year;
                $academicYearStart = now()->startOfYear();
                $academicYearEnd = now()->endOfYear();
                
                $previousOverseasTravels = [];
                $previousLeaves = \App\Models\Leave::where('employee_id', $leave->employee_id)
                    ->where('vc_status', 'approved')
                    ->whereBetween('commencement_date', [$academicYearStart, $academicYearEnd])
                    ->where('id', '!=', $leave->id) // Exclude current leave
                    ->with(['travels'])
                    ->get();
                    
                foreach ($previousLeaves as $prevLeave) {
                    foreach ($prevLeave->travels as $travel) {
                        $previousOverseasTravels[] = [
                            'leave_id' => $prevLeave->id,
                            'country' => $travel->country,
                            'from_datetime' => $travel->from_datetime,
                            'to_datetime' => $travel->to_datetime,
                        ];
                    }
                }

                return view('leaves.edit', compact('leave', 'countries', 'previousOverseasTravels'));
            }

            // If conditions are not met, redirect with an error.
            return redirect()->route('leaves.show', $leave->id)->with('error', 'This leave application cannot be edited at this stage by your role.');
        } catch (\Exception $e) {
            Log::error('Error in edit method:', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return redirect()->route('leaves.index')->with('error', 'An error occurred while loading the edit form.');
        }
    }

    /**
     * Update the specified leave application in storage.
     * This action is performed by MA when an application is sent back for edits.
     */
    public function update(Request $request, Leave $leave)
    {
        try {
            $currentRole = $this->getCurrentRole();
            $authenticatedEmployee = Auth::guard('employee')->user();

            // Verify that the current user is MA and has permission to edit this application.
            if ($currentRole !== 'MA' || !$leave->ma_can_edit_applicant_data) {
                return redirect()->route('leaves.show', $leave->id)->with('error', 'You are not authorized to edit this application at this stage.');
            }

            // Validate the updated application data.
            $validatedData = $request->validate([
                // Ensure the submitted employee_id matches the authenticated user's employee_id.
                'employee_id' => 'required|string|max:255|in:' . $authenticatedEmployee->employee_id,
                'applicant_name' => 'required|string|max:255',
                'designation' => 'required|string|max:255',
                'department' => 'required|string|max:255',
                'faculty' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'mobile' => 'required|string|max:255',
                'category' => ['required', Rule::in(['Academic', 'Executive Officer', 'Academic Support'])],
                'leave_type' => 'required|string|max:255',
                'commencement_date' => 'required|date',
                'completion_date' => 'required|date|after_or_equal:commencement_date',
                'falls_within_vacation_period' => 'required|boolean',
                'purpose_remarks' => 'nullable|string',
                'travel_country' => 'nullable|array',
                'travel_country.*' => 'nullable|string|max:255',
                'travel_from_datetime' => 'nullable|array',
                'travel_from_datetime.*' => 'nullable|date',
                'travel_to_datetime' => 'nullable|array',
                'travel_to_datetime.*' => 'nullable|date|after_or_equal:travel_from_datetime.*',
                'previous_leave_records' => 'nullable|string',
                'vacation_period_pdf' => 'nullable|file|mimes:pdf|max:10240', // 10MB max
                'work_coverage_pdf' => 'nullable|file|mimes:pdf|max:10240', // 10MB max
            ]);

            // Replace the `employee_id` string from the form with the actual foreign key ID.
            $validatedData['employee_id'] = $authenticatedEmployee->id;

            // Recalculate duration based on potentially updated dates.
            $commencementDate = Carbon::parse($validatedData['commencement_date']);
            $completionDate = Carbon::parse($validatedData['completion_date']);
            $diff = $commencementDate->diff($completionDate);
            $validatedData['duration_months'] = $diff->y * 12 + $diff->m;
            $validatedData['duration_days'] = $diff->d;

            // Handle PDF file upload for vacation period
            if ($request->hasFile('vacation_period_pdf')) {
                $pdfFile = $request->file('vacation_period_pdf');
                $pdfName = 'vacation_period_' . time() . '_' . $authenticatedEmployee->employee_id . '.' . $pdfFile->getClientOriginalExtension();
                $pdfPath = $pdfFile->storeAs('vacation_period_pdfs', $pdfName, 'public');
                $validatedData['vacation_period_pdf'] = $pdfPath;
            }

            // Handle PDF file upload for work coverage arrangements
            if ($request->hasFile('work_coverage_pdf')) {
                $pdfFile = $request->file('work_coverage_pdf');
                $pdfName = 'work_coverage_' . time() . '_' . $authenticatedEmployee->employee_id . '.' . $pdfFile->getClientOriginalExtension();
                $pdfPath = $pdfFile->storeAs('work_coverage_pdfs', $pdfName, 'public');
                $validatedData['work_coverage_pdf'] = $pdfPath;
            }

            // Remove travel fields before updating the Leave record
            unset(
                $validatedData['travel_country'],
                $validatedData['travel_from_datetime'],
                $validatedData['travel_to_datetime']
            );

            // Set draft status to submitted
            $validatedData['draft_status'] = 'submitted';

            // Reset all approval statuses to 'pending' for re-evaluation.
            $validatedData['ma_status'] = 'pending';
            $validatedData['ma_remarks'] = null;
            $validatedData['ma_date'] = null;
            $validatedData['ma_signature_name'] = null;
            $validatedData['ma_can_edit_applicant_data'] = true; // MA can edit applicant data again after resubmit

            $validatedData['hod_status'] = 'pending';
            $validatedData['hod_remarks'] = null;
            $validatedData['hod_date'] = null;
            $validatedData['hod_signature_name'] = null;

            $validatedData['dean_status'] = 'pending';
            $validatedData['dean_remarks'] = null;
            $validatedData['dean_date'] = null;
            $validatedData['dean_signature_name'] = null;

            $validatedData['vc_status'] = 'pending';
            $validatedData['vc_remarks'] = null;
            $validatedData['vc_date'] = null;
            $validatedData['vc_signature_name'] = null;

            $validatedData['ma_final_review_status'] = 'pending';
            $validatedData['ma_final_review_remarks'] = null;
            $validatedData['ma_final_review_date'] = null;

            // Update the leave record
            $leave->update($validatedData);

            // Delete existing travel entries and create new ones
            $leave->travels()->delete();
            
            // Save multiple travel entries if provided and all fields are filled
            if (!empty($request->travel_country) && is_array($request->travel_country)) {
                foreach ($request->travel_country as $i => $country) {
                    $from = $request->travel_from_datetime[$i] ?? null;
                    $to = $request->travel_to_datetime[$i] ?? null;
                    // Only save if all fields are filled
                    if ($country && $from && $to) {
                        $leave->travels()->create([
                            'country' => $country,
                            'from_datetime' => $from,
                            'to_datetime' => $to,
                        ]);
                    }
                }
            }

            return redirect()->route('leaves.show', $leave->id)->with('success', 'Leave application updated successfully!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation error in update method:', ['errors' => $e->errors()]);
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            Log::error('Error in update method:', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return redirect()->back()->with('error', 'An error occurred while updating the leave application.')->withInput();
        }
    }

    /**
     * Show the MA approval form (initial review).
     */
    public function maApproveForm(Leave $leave)
    {
        return view('leaves.ma_approve', compact('leave'));
    }

    /**
     * Process MA's initial review decision.
     */
    public function maApprove(Request $request, Leave $leave)
    {
        // Validate MA's input.
        $validatedData = $request->validate([
            'ma_status' => ['required', Rule::in(['reviewed', 'rejected_by_ma'])],
            'ma_remarks' => 'required|string', // Remarks are required
            'ma_signature_name' => 'required|string|max:255',
        ]);

        // Update the leave record with MA's decision.
        $leave->update([
            'ma_status' => $validatedData['ma_status'],
            'ma_remarks' => $validatedData['ma_remarks'],
            'ma_date' => Carbon::now(),
            'ma_signature_name' => $validatedData['ma_signature_name'],
            // Set 'ma_can_edit_applicant_data' based on MA's decision.
            // If MA rejects, the applicant can edit again; otherwise, editing is locked.
            'ma_can_edit_applicant_data' => ($validatedData['ma_status'] === 'rejected_by_ma'),
        ]);

        return redirect()->route('leaves.show', $leave->id)->with('success', 'MA review submitted successfully!');
    }


    /**
     * Show the HOD approval form.
     */
    public function hodApproveForm(Leave $leave)
    {
        return view('leaves.hod_approve', compact('leave'));
    }

    /**
     * Process HOD approval.
     */
    public function hodApprove(Request $request, Leave $leave)
    {
        // Validate HOD's input.
        $validatedData = $request->validate([
            'hod_status' => ['required', Rule::in(['recommended', 'not recommended'])],
            'hod_remarks' => 'required|string', // Remarks are required for all recommendations/rejections
            'hod_signature_name' => 'required|string|max:255',
        ]);

        // Update the leave record with HOD's decision.
        $leave->update([
            'hod_status' => $validatedData['hod_status'],
            'hod_remarks' => $validatedData['hod_remarks'],
            'hod_date' => Carbon::now(),
            'hod_signature_name' => $validatedData['hod_signature_name'],
            'ma_can_edit_applicant_data' => false, // Basic applicant data cannot be edited after HOD acts
        ]);

        return redirect()->route('leaves.show', $leave->id)->with('success', 'HOD approval updated successfully!');
    }

    /**
     * Show the Dean approval form.
     */
    public function deanApproveForm(Leave $leave)
    {
        return view('leaves.dean_approve', compact('leave'));
    }

    /**
     * Process Dean approval.
     */
    public function deanApprove(Request $request, Leave $leave)
    {
        // Validate Dean's input.
        $validatedData = $request->validate([
            'dean_status' => ['required', Rule::in(['recommended', 'not recommended'])],
            'dean_signature_name' => 'required|string|max:255',
            'dean_remarks' => 'required|string', // Remarks are required
        ]);

        // Update the leave record with Dean's decision.
        $leave->update([
            'dean_status' => $validatedData['dean_status'],
            'dean_remarks' => $validatedData['dean_remarks'],
            'dean_date' => Carbon::now(),
            'dean_signature_name' => $validatedData['dean_signature_name'],
            'ma_can_edit_applicant_data' => false, // Basic applicant data cannot be edited after Dean acts
        ]);

        return redirect()->route('leaves.show', $leave->id)->with('success', 'Dean approval updated successfully!');
    }

    // Registrar and Bursar approval forms/methods are removed as per new simplified paths.

    /**
     * Show the VC approval form.
     */
    public function vcApproveForm(Leave $leave)
    {
        // For Academic Staff path: MA -> HOD -> Dean -> VC
        // Ensure Dean has recommended before VC can approve IF applicant is Academic Staff.
        // For HOD/Dean/MA applicants, their paths are different and don't strictly require previous stage recommendation.
        // VC's form is accessible if the leave has passed the previous stage in its specific path.
        $applicantDesignation = $leave->employee->designation;

        if ($applicantDesignation === 'Academic') {
            if ($leave->dean_status !== 'recommended' && $leave->dean_status !== 'skipped') { // Dean approval or skipped needed
                return redirect()->route('leaves.show', $leave->id)->with('error', 'Dean approval is pending or not recommended for Academic Staff. Vice-Chancellor cannot approve yet.');
            }
        } elseif ($applicantDesignation === 'HOD' || $applicantDesignation === 'MA') {
            if ($leave->dean_status !== 'recommended' && $leave->dean_status !== 'skipped') { // Dean approval or skipped needed
                return redirect()->route('leaves.show', $leave->id)->with('error', 'Dean approval is pending or not recommended. Vice-Chancellor cannot approve yet.');
            }
        } elseif ($applicantDesignation === 'Dean') {
            if ($leave->hod_status !== 'recommended' && $leave->hod_status !== 'skipped') { // HOD approval or skipped needed
                return redirect()->route('leaves.show', $leave->id)->with('error', 'HOD approval is pending or not recommended. Vice-Chancellor cannot approve yet.');
            }
        }
        // Executive Officer and Academic Support staff might have different rules, currently not defined.

        return view('leaves.vc_approve', compact('leave'));
    }

    /**
     * Process Vice-Chancellor approval (Final Decision).
     * After VC acts, the application is forwarded to MA for final review.
     */
    public function vcApprove(Request $request, Leave $leave)
    {
        // Validate VC's input.
        $validatedData = $request->validate([
            'vc_status' => ['required', Rule::in(['approved', 'not approved'])],
            'vc_signature_name' => 'required|string|max:255',
            'vc_remarks' => 'required|string', // Remarks are required
        ]);

        // Update the leave record with VC's final decision.
        $leave->update([
            'vc_status' => $validatedData['vc_status'],
            'vc_remarks' => $validatedData['vc_remarks'],
            'vc_date' => Carbon::now(),
            'vc_signature_name' => $validatedData['vc_signature_name'],
            'ma_can_edit_applicant_data' => false, // Basic applicant data cannot be edited after VC acts
            'ma_final_review_status' => 'pending', // Set status for MA's final review
        ]);

        // If VC rejects, the process is terminated for the applicant (cannot edit).
        // If VC approves, it goes to MA Final Review.
        // The applicant can always view the final status.
        if ($validatedData['vc_status'] === 'not approved') {
            return redirect()->route('leaves.show', $leave->id)->with('error', 'Leave application has been NOT APPROVED by VC. Process terminated.');
        }

        return redirect()->route('leaves.show', $leave->id)->with('success', 'Vice-Chancellor decision submitted. Application forwarded to MA for final review.');
    }

    /**
     * Display applications that are ready for MA's final review.
     */
    public function maFinalReviewIndex()
    {
        $currentRole = $this->getCurrentRole();
        // Only MA can view this section.
        if ($currentRole !== 'MA') {
            return redirect()->route('leaves.index')->with('error', 'You are not authorized to view this section.');
        }

        // Fetch applications where VC has made a decision and MA has not yet acknowledged.
        $leavesForReview = Leave::whereIn('vc_status', ['approved', 'not approved'])
                                ->where('ma_final_review_status', 'pending')
                                ->orderBy('updated_at', 'desc')
                                ->get();
        return view('leaves.ma_final_review_index', compact('leavesForReview', 'currentRole'));
    }

    /**
     * Show the MA final review form for a specific application.
     */
    public function maFinalReviewForm(Leave $leave)
    {
        $currentRole = $this->getCurrentRole();
        // Only MA can access this form.
        if ($currentRole !== 'MA') {
            return redirect()->route('leaves.index')->with('error', 'You are not authorized to access this form.');
        }

        // Ensure VC has made a decision and MA has not yet acknowledged this specific application.
        if (in_array($leave->vc_status, ['approved', 'not approved']) && $leave->ma_final_review_status === 'pending') {
            return view('leaves.ma_final_review', compact('leave', 'currentRole'));
        }
        return redirect()->route('leaves.show', $leave->id)->with('error', 'This application is not ready for MA final review or has already been acknowledged.');
    }

    /**
     * Process MA's final acknowledgement and optional leave detail updates.
     */
    public function maFinalReviewAcknowledge(Request $request, Leave $leave)
    {
        $currentRole = $this->getCurrentRole();
        // Only MA can perform this action.
        if ($currentRole !== 'MA') {
            return redirect()->route('leaves.index')->with('error', 'You are not authorized to perform this action.');
        }

        // Validate MA's final review input.
        $validatedData = $request->validate([
            'ma_final_review_remarks' => 'nullable|string',
            'leave_type' => 'required|string|max:255', // MA can update leave type
            'duration_months' => 'nullable|integer',    // MA can update duration
            'duration_days' => 'nullable|integer',      // MA can update duration
        ]);

        // Ensure VC has made a decision and MA has not yet acknowledged this specific application.
        if (in_array($leave->vc_status, ['approved', 'not approved']) && $leave->ma_final_review_status === 'pending') {
            $leave->update([
                'ma_final_review_status' => 'acknowledged',
                'ma_final_review_remarks' => $validatedData['ma_final_review_remarks'],
                'ma_final_review_date' => Carbon::now(),
                'leave_type' => $validatedData['leave_type'], // Update leave type
                'duration_months' => $validatedData['duration_months'] ?? $leave->duration_months, // Update if provided, else keep original
                'duration_days' => $validatedData['duration_days'] ?? $leave->duration_days,       // Update if provided, else keep original
            ]);
            // After finalization, the record is conceptually "cleared" from the MA Final Review view
            // by changing its status to acknowledged.
            return redirect()->route('leaves.ma_final_review_index')->with('success', 'MA has acknowledged the final decision and updated leave details. Application finalized.');
        }
        return redirect()->route('leaves.show', $leave->id)->with('error', 'Could not acknowledge final decision. Application status mismatch.');
    }

    /**
     * Display an employee summary table.
     */
    public function employeeSummary(Request $request)
    {
        $currentRole = $this->getCurrentRole();
        // Only specific roles can view the employee summary table.
        if (!in_array($currentRole, ['MA', 'HOD', 'Dean', 'VC', 'Registrar', 'Bursar', 'Admin'])) {
            return redirect()->route('leaves.index')->with('error', 'You are not authorized to view the employee summary.');
        }

        // Start a query to retrieve Leave applications, eager-loading the associated employee.
        $query = Leave::query()->with('employee');

        // Apply filters based on request parameters.
        if ($request->filled('employee_id')) {
            $employee = Employee::where('employee_id', $request->employee_id)->first();
            if ($employee) {
                $query->where('employee_id', $employee->id);
            } else {
                // Flash an error message if the employee ID is not found.
                Session::flash('error', 'Employee not found.');
            }
        }

        if ($request->filled('year')) {
            $query->whereYear('commencement_date', $request->year);
        }

        if ($request->filled('month')) {
            $query->whereMonth('commencement_date', $request->month);
        }

        if ($request->filled('day')) {
            $query->whereDay('commencement_date', $request->day);
        }

        // Order the results and retrieve them.
        $leaves = $query->orderBy('commencement_date', 'desc')->get();

        // Pass the retrieved leaves and current role to the view.
        return view('leaves.employee_summary', compact('leaves', 'currentRole'));
    }

    /**
     * Display MA's personal leave applications.
     */
    public function maPersonalLeavesIndex()
    {
        $currentRole = $this->getCurrentRole();
        $authenticatedEmployeeId = Auth::guard('employee')->id();

        // Only MA can view this section.
        if ($currentRole !== 'MA') {
            return redirect()->route('leaves.index')->with('error', 'You are not authorized to view this section.');
        }

        // Fetch leaves applied by the authenticated MA.
        $maLeaves = Leave::where('employee_id', $authenticatedEmployeeId)
                         ->orderBy('created_at', 'desc')
                         ->get();

        return view('leaves.ma_personal_leaves', compact('maLeaves', 'currentRole'));
    }

    /**
     * Upload work coverage PDF for an existing leave application.
     */
    public function uploadWorkCoveragePdf(Request $request, Leave $leave)
    {
        try {
            // Validate the request
            $request->validate([
                'work_coverage_pdf' => 'required|file|mimes:pdf|max:10240', // 10MB max
            ]);

            // Get the authenticated employee
            $authenticatedEmployee = Auth::guard('employee')->user();

            if (!$authenticatedEmployee) {
                return redirect()->route('login')->with('error', 'Please log in to upload documents.');
            }

            // Check if user has permission to upload (applicant or MA)
            $currentRole = $this->getCurrentRole();
            $isApplicant = ($authenticatedEmployee->id === $leave->employee_id);
            
            if (!($isApplicant || $currentRole === 'MA')) {
                return redirect()->route('leaves.show', $leave->id)->with('error', 'You are not authorized to upload documents for this leave application.');
            }

            // Handle PDF file upload
            if ($request->hasFile('work_coverage_pdf')) {
                $pdfFile = $request->file('work_coverage_pdf');
                $pdfName = 'work_coverage_' . time() . '_' . $authenticatedEmployee->employee_id . '.' . $pdfFile->getClientOriginalExtension();
                $pdfPath = $pdfFile->storeAs('work_coverage_pdfs', $pdfName, 'public');
                
                // Update the leave record
                $leave->update([
                    'work_coverage_pdf' => $pdfPath
                ]);

                return redirect()->route('leaves.show', $leave->id)->with('success', 'Work coverage PDF uploaded successfully!');
            }

            return redirect()->route('leaves.show', $leave->id)->with('error', 'No PDF file was uploaded.');
        } catch (\Exception $e) {
            Log::error('Error uploading work coverage PDF:', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return redirect()->route('leaves.show', $leave->id)->with('error', 'An error occurred while uploading the PDF.');
        }
    }

    /**
     * Save leave application as draft.
     */
    public function saveDraft(Request $request)
    {
        try {
            $authenticatedEmployee = Auth::guard('employee')->user();

            // Validate the draft data (same as store but with draft status)
            $validatedData = $request->validate([
                'employee_id' => 'required|string|max:255|in:' . $authenticatedEmployee->employee_id,
                'applicant_name' => 'required|string|max:255',
                'designation' => 'required|string|max:255',
                'department' => 'required|string|max:255',
                'faculty' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'mobile' => 'required|string|max:255',
                'category' => ['required', Rule::in(['Academic', 'Executive Officer', 'Academic Support'])],
                'leave_type' => 'required|string|max:255',
                'commencement_date' => 'required|date',
                'completion_date' => 'required|date|after_or_equal:commencement_date',
                'falls_within_vacation_period' => 'required|boolean',
                'purpose_remarks' => 'nullable|string',
                'travel_country' => 'nullable|array',
                'travel_country.*' => 'nullable|string|max:255',
                'travel_from_datetime' => 'nullable|array',
                'travel_from_datetime.*' => 'nullable|date',
                'travel_to_datetime' => 'nullable|array',
                'travel_to_datetime.*' => 'nullable|date|after_or_equal:travel_from_datetime.*',
                'previous_leave_records' => 'nullable|string',
                'vacation_period_pdf' => 'nullable|file|mimes:pdf|max:10240',
                'work_coverage_pdf' => 'nullable|file|mimes:pdf|max:10240',
                'teaching_cover_person' => 'nullable|string|max:255',
                'administrative_cover_person' => 'nullable|string|max:255',
                'other_cover_person' => 'nullable|string|max:255',
            ]);

            // Replace the `employee_id` string with the actual foreign key ID
            $validatedData['employee_id'] = $authenticatedEmployee->id;

            // Calculate duration
            $commencementDate = Carbon::parse($validatedData['commencement_date']);
            $completionDate = Carbon::parse($validatedData['completion_date']);
            $diff = $commencementDate->diff($completionDate);
            $validatedData['duration_months'] = $diff->y * 12 + $diff->m;
            $validatedData['duration_days'] = $diff->d;

            // Set draft status
            $validatedData['draft_status'] = 'draft';
            $validatedData['applicant_declaration_date'] = null; // No declaration for drafts

            // Handle PDF file uploads
            if ($request->hasFile('vacation_period_pdf')) {
                $pdfFile = $request->file('vacation_period_pdf');
                $pdfName = 'vacation_period_' . time() . '_' . $authenticatedEmployee->employee_id . '.' . $pdfFile->getClientOriginalExtension();
                $pdfPath = $pdfFile->storeAs('vacation_period_pdfs', $pdfName, 'public');
                $validatedData['vacation_period_pdf'] = $pdfPath;
            }

            if ($request->hasFile('work_coverage_pdf')) {
                $pdfFile = $request->file('work_coverage_pdf');
                $pdfName = 'work_coverage_' . time() . '_' . $authenticatedEmployee->employee_id . '.' . $pdfFile->getClientOriginalExtension();
                $pdfPath = $pdfFile->storeAs('work_coverage_pdfs', $pdfName, 'public');
                $validatedData['work_coverage_pdf'] = $pdfPath;
            }

            // Remove travel fields before creating the Leave record
            unset(
                $validatedData['travel_country'],
                $validatedData['travel_from_datetime'],
                $validatedData['travel_to_datetime']
            );

            // Set all approval statuses to null for drafts
            $validatedData['ma_status'] = null;
            $validatedData['ma_remarks'] = null;
            $validatedData['ma_date'] = null;
            $validatedData['ma_signature_name'] = null;
            $validatedData['ma_can_edit_applicant_data'] = true;

            $validatedData['hod_status'] = null;
            $validatedData['hod_remarks'] = null;
            $validatedData['hod_date'] = null;
            $validatedData['hod_signature_name'] = null;

            $validatedData['dean_status'] = null;
            $validatedData['dean_remarks'] = null;
            $validatedData['dean_date'] = null;
            $validatedData['dean_signature_name'] = null;

            $validatedData['vc_status'] = null;
            $validatedData['vc_remarks'] = null;
            $validatedData['vc_date'] = null;
            $validatedData['vc_signature_name'] = null;

            $validatedData['ma_final_review_status'] = null;
            $validatedData['ma_final_review_remarks'] = null;
            $validatedData['ma_final_review_date'] = null;

            // Create the draft leave record
            $leave = Leave::create($validatedData);

            // Save travel entries if provided
            if (!empty($request->travel_country) && is_array($request->travel_country)) {
                foreach ($request->travel_country as $i => $country) {
                    $from = $request->travel_from_datetime[$i] ?? null;
                    $to = $request->travel_to_datetime[$i] ?? null;
                    if ($country && $from && $to) {
                        $leave->travels()->create([
                            'country' => $country,
                            'from_datetime' => $from,
                            'to_datetime' => $to,
                        ]);
                    }
                }
            }

            return redirect()->route('leaves.index')->with('success', 'Leave application saved as draft successfully!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            Log::error('Error saving draft:', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return redirect()->back()->with('error', 'An error occurred while saving the draft.')->withInput();
        }
    }

    /**
     * Cancel a leave application.
     */
    public function cancelLeave(Request $request, Leave $leave)
    {
        try {
            $authenticatedEmployee = Auth::guard('employee')->user();

            // Check if the authenticated user is the applicant
            if ($leave->employee_id !== $authenticatedEmployee->id) {
                return redirect()->back()->with('error', 'You are not authorized to cancel this leave application.');
            }

            // Check if the leave can be cancelled (only drafts or pending applications)
            if ($leave->draft_status === 'cancelled') {
                return redirect()->back()->with('error', 'This leave application is already cancelled.');
            }

            if ($leave->ma_status !== null && $leave->ma_status !== 'pending') {
                return redirect()->back()->with('error', 'Cannot cancel leave application that has already been processed.');
            }

            // Update the leave status to cancelled
            $leave->update([
                'draft_status' => 'cancelled',
                'ma_status' => 'cancelled',
                'ma_remarks' => 'Application cancelled by applicant',
                'ma_date' => Carbon::now(),
                'ma_signature_name' => $authenticatedEmployee->full_name,
            ]);

            return redirect()->route('leaves.index')->with('success', 'Leave application cancelled successfully!');
        } catch (\Exception $e) {
            Log::error('Error cancelling leave:', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return redirect()->back()->with('error', 'An error occurred while cancelling the leave application.');
        }
    }
}