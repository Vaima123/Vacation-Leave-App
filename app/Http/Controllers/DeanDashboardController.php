<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Employee;
use App\Models\VacationLeave;
use App\Models\FacultyDean;
use App\Services\ProcessStateService;
use App\Services\ReferenceNumberService;

class DeanDashboardController extends Controller
{
    /**
     * Hardcoded Dean employee number
     * TODO: In production, replace with Auth::user()->employee_no
     */
    private $deanEmployeeNo = 5045;

    /**
     * Display Dean dashboard
     */
    public function index()
    {
        $deanEmployeeNo = $this->deanEmployeeNo;
        
        // Get Dean's faculty_id from faculty_deans table
        $deanFaculty = FacultyDean::active()
            ->byEmployeeNumber($deanEmployeeNo)
            ->first();

        if (!$deanFaculty) {
            return redirect()->back()->with('error', 'Dean faculty not found or inactive');
        }

        $facultyId = $deanFaculty->faculty_id;

        // Create a dummy Dean object for display
        $dean = (object) [
            'employee_no' => $deanEmployeeNo,
            'full_name' => 'Dean User (Employee #' . $deanEmployeeNo . ')',
            'faculty_id' => $facultyId
        ];

        // Get all employees in the same faculty as Dean
        $facultyEmployees = Employee::where('faculty_id', $facultyId)->get();

        // Get leave applications that need Dean processing (only from Dean's faculty)
        $leaveApplications = VacationLeave::where('process_state', 'dean_process')
            ->where('status', 'submitted')
            ->where('faculty_id', $facultyId)
            ->with(['employee', 'travels'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Group applications by process state (only from Dean's faculty)
        $applicationsByState = collect();
        foreach (ProcessStateService::getAllProcessStates() as $state) {
            $applicationsByState[$state] = VacationLeave::where('process_state', $state)
                ->where('status', 'submitted')
                ->where('faculty_id', $facultyId)
                ->with(['employee', 'travels'])
                ->orderBy('created_at', 'desc')
                ->get();
        }

        // Get statistics
        $statistics = $this->getDeanStatistics($deanEmployeeNo, $facultyId);

        return view('dean.dashboard', compact(
            'dean',
            'facultyEmployees',
            'leaveApplications',
            'applicationsByState',
            'statistics'
        ));
    }

    /**
     * Show leave application details
     */
    public function show($id)
    {
        $deanEmployeeNo = $this->deanEmployeeNo;
        
        // Get Dean's faculty_id
        $deanFaculty = FacultyDean::active()
            ->byEmployeeNumber($deanEmployeeNo)
            ->first();

        if (!$deanFaculty) {
            return redirect()->route('dean.dashboard')->with('error', 'Dean faculty not found');
        }

        $facultyId = $deanFaculty->faculty_id;
        
        $leaveApplication = VacationLeave::with(['employee', 'department', 'faculty', 'travels'])
            ->where('id', $id)
            ->where('process_state', 'dean_process')
            ->where('status', 'submitted')
            ->where('faculty_id', $facultyId)
            ->first();

        if (!$leaveApplication) {
            return redirect()->route('dean.dashboard')->with('error', 'Application not found or not in your faculty');
        }

        return view('leaves.comprehensive_show', compact('leaveApplication'));
    }

    /**
     * Process leave application (approve/reject/return)
     */
    public function process(Request $request, $id)
    {
        $deanEmployeeNo = $this->deanEmployeeNo;
        
        // Get Dean's faculty_id
        $deanFaculty = FacultyDean::active()
            ->byEmployeeNumber($deanEmployeeNo)
            ->first();

        if (!$deanFaculty) {
            return redirect()->route('dean.dashboard')->with('error', 'Dean faculty not found');
        }

        $facultyId = $deanFaculty->faculty_id;
        
        $application = VacationLeave::where('id', $id)
            ->where('process_state', 'dean_process')
            ->where('status', 'submitted')
            ->where('faculty_id', $facultyId)
            ->first();

        if (!$application) {
            return redirect()->route('dean.dashboard')->with('error', 'Application not found or not in your faculty');
        }

        $action = $request->input('action');
        $comments = $request->input('comments');

        switch ($action) {
            case 'approve':
                $application->process_state = 'vc_approve';
                $application->dean_comments = $comments;
                $application->dean_processed_at = now();
                break;
                
            case 'return':
                $application->process_state = 'returned_edit';
                $application->dean_comments = $comments;
                $application->dean_processed_at = now();
                break;
                
            case 'reject':
                $application->process_state = 'rejected';
                $application->dean_comments = $comments;
                $application->dean_processed_at = now();
                break;
                
            default:
                return redirect()->back()->with('error', 'Invalid action');
        }

        $application->save();

        $actionText = ucfirst($action);
        return redirect()->route('dean.dashboard')->with('success', "Application {$actionText} successfully");
    }

    /**
     * Get Dean statistics
     */
    private function getDeanStatistics($deanEmployeeNo, $facultyId)
    {
        $total = VacationLeave::where('process_state', 'dean_process')
            ->where('status', 'submitted')
            ->where('faculty_id', $facultyId)
            ->count();

        $pending = VacationLeave::where('process_state', 'dean_process')
            ->where('status', 'submitted')
            ->where('faculty_id', $facultyId)
            ->count();

        $needs_attention = VacationLeave::where('process_state', 'dean_process')
            ->where('status', 'submitted')
            ->where('faculty_id', $facultyId)
            ->where('created_at', '<=', now()->subDays(3))
            ->count();

        // Count applications that have moved past Dean processing (approved by Dean)
        $approved = VacationLeave::where('process_state', '!=', 'dean_process')
            ->where('process_state', '!=', 'rejected')
            ->where('status', 'submitted')
            ->where('faculty_id', $facultyId)
            ->count();

        return [
            'total' => $total,
            'pending' => $pending,
            'needs_attention' => $needs_attention,
            'approved' => $approved
        ];
    }

    /**
     * Show employee information for Dean to view and update
     */
    public function showEmployee($employeeNo)
    {
        $deanEmployeeNo = $this->deanEmployeeNo;
        
        // Get Dean's faculty_id
        $deanFaculty = FacultyDean::active()
            ->byEmployeeNumber($deanEmployeeNo)
            ->first();

        if (!$deanFaculty) {
            return redirect()->route('dean.dashboard')->with('error', 'Dean faculty not found');
        }

        $facultyId = $deanFaculty->faculty_id;
        
        // Verify this employee is in the same faculty as Dean
        $employee = Employee::where('employee_no', $employeeNo)
            ->where('faculty_id', $facultyId)
            ->first();

        if (!$employee) {
            return redirect()->route('dean.dashboard')->with('error', 'Employee not found or not in your faculty');
        }

        return view('dean.employee_info', compact('employee', 'deanEmployeeNo'));
    }

    /**
     * Update employee information
     */
    public function updateEmployee(Request $request, $employeeNo)
    {
        $deanEmployeeNo = $this->deanEmployeeNo;
        
        // Get Dean's faculty_id
        $deanFaculty = FacultyDean::active()
            ->byEmployeeNumber($deanEmployeeNo)
            ->first();

        if (!$deanFaculty) {
            return redirect()->route('dean.dashboard')->with('error', 'Dean faculty not found');
        }

        $facultyId = $deanFaculty->faculty_id;
        
        // Verify this employee is in the same faculty as Dean
        $employee = Employee::where('employee_no', $employeeNo)
            ->where('faculty_id', $facultyId)
            ->first();

        if (!$employee) {
            return redirect()->route('dean.dashboard')->with('error', 'Employee not found or not in your faculty');
        }

        // Validate the request
        $validatedData = $request->validate([
            'first_name' => 'nullable|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'initials' => 'nullable|string|max:10',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:Male,Female,Other',
            'national_id' => 'nullable|string|max:50',
            'passport_number' => 'nullable|string|max:50',
            'mobile_no' => 'nullable|string|max:20',
            'home_phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'emergency_contact_name' => 'nullable|string|max:255',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'emergency_contact_relationship' => 'nullable|string|max:100',
            'permanent_address' => 'nullable|string',
            'current_address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'state_province' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:100',
            'designation' => 'nullable|string|max:255',
            'department' => 'nullable|string|max:255',
            'faculty' => 'nullable|string|max:255',
            'date_of_appointment' => 'nullable|date',
            'date_of_confirmation' => 'nullable|date',
            'employment_status' => 'nullable|string|max:100',
            'employment_type' => 'nullable|string|max:100',
            'basic_salary' => 'nullable|numeric|min:0',
            'highest_qualification' => 'nullable|string|max:255',
            'institution' => 'nullable|string|max:255',
            'graduation_year' => 'nullable|integer|min:1900|max:' . (date('Y') + 10),
            'specializations' => 'nullable|string',
            'professional_memberships' => 'nullable|string',
            'awards_achievements' => 'nullable|string',
            'bank_name' => 'nullable|string|max:255',
            'bank_branch' => 'nullable|string|max:255',
            'account_number' => 'nullable|string|max:50',
            'account_holder_name' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        // Update the employee
        $employee->update($validatedData);

        return redirect()->route('dean.employee.show', $employeeNo)
            ->with('success', 'Employee information updated successfully');
    }

    /**
     * Export leave applications for faculty
     */
    public function export(Request $request)
    {
        $deanEmployeeNo = $this->deanEmployeeNo;
        
        // Get Dean's faculty_id
        $deanFaculty = FacultyDean::active()
            ->byEmployeeNumber($deanEmployeeNo)
            ->first();

        if (!$deanFaculty) {
            return redirect()->route('dean.dashboard')->with('error', 'Dean faculty not found');
        }

        $facultyId = $deanFaculty->faculty_id;
        
        $applications = VacationLeave::where('process_state', 'dean_process')
            ->where('status', 'submitted')
            ->where('faculty_id', $facultyId)
            ->with(['employee', 'travels'])
            ->orderBy('created_at', 'desc')
            ->get();

        // TODO: Implement CSV/Excel export
        return response()->json([
            'data' => $applications->toArray(),
            'message' => 'Export functionality to be implemented'
        ]);
    }
}
