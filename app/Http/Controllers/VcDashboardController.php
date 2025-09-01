<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Employee;
use App\Models\VacationLeave;
use App\Services\ProcessStateService;
use App\Services\ReferenceNumberService;

class VcDashboardController extends Controller
{
    /**
     * Hardcoded VC employee number
     * TODO: In production, replace with Auth::user()->employee_no
     */
    private $vcEmployeeNo = 10390;

    /**
     * Display VC dashboard
     */
    public function index()
    {
        $vcEmployeeNo = $this->vcEmployeeNo;
        
        // Create a dummy VC object since we're not validating against employees table
        $vc = (object) [
            'employee_no' => $vcEmployeeNo,
            'full_name' => 'VC User (Employee #' . $vcEmployeeNo . ')'
        ];

        // Get all employees in the university (VC has access to all)
        $universityEmployees = Employee::all();

        // Get ALL leave applications in the system (VC has full access)
        $leaveApplications = VacationLeave::with(['employee', 'travels'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Group applications by process state (including all states)
        $applicationsByState = collect();
        foreach (ProcessStateService::getAllProcessStates() as $state) {
            $applicationsByState[$state] = VacationLeave::where('process_state', $state)
                ->with(['employee', 'travels'])
                ->orderBy('created_at', 'desc')
                ->get();
        }

        // Get statistics for all applications
        $statistics = $this->getVcStatistics($vcEmployeeNo);

        return view('vc.dashboard', compact(
            'vc',
            'universityEmployees',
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
        $vcEmployeeNo = $this->vcEmployeeNo;
        
        $leaveApplication = VacationLeave::with(['employee', 'department', 'faculty', 'travels'])
            ->where('id', $id)
            ->first();

        if (!$leaveApplication) {
            return redirect()->route('vc.dashboard')->with('error', 'Application not found');
        }

        return view('leaves.comprehensive_show', compact('leaveApplication'));
    }

    /**
     * Process leave application (approve/reject/return)
     */
    public function process(Request $request, $id)
    {
        $vcEmployeeNo = $this->vcEmployeeNo;
        
        // VC can process applications in various states
        $application = VacationLeave::where('id', $id)
            ->whereIn('process_state', ['vc_approve', 'ma_finalize', 'rejected'])
            ->first();

        if (!$application) {
            return redirect()->route('vc.dashboard')->with('error', 'Application not found or cannot be processed');
        }

        $action = $request->input('action');
        $comments = $request->input('comments');

        // Only allow processing if application is in vc_approve state
        if ($application->process_state !== 'vc_approve') {
            return redirect()->back()->with('error', 'This application cannot be processed further');
        }

        switch ($action) {
            case 'approve':
                $application->process_state = 'ma_final_edit';
                $application->vc_comments = $comments;
                $application->vc_processed_at = now();
                $application->vc_employee_no = $vcEmployeeNo;
                break;
                
            case 'return':
                $application->process_state = 'returned_edit';
                $application->vc_comments = $comments;
                $application->vc_processed_at = now();
                $application->vc_employee_no = $vcEmployeeNo;
                break;
                
            case 'reject':
                $application->process_state = 'rejected';
                $application->vc_comments = $comments;
                $application->vc_processed_at = now();
                $application->vc_employee_no = $vcEmployeeNo;
                break;
                
            default:
                return redirect()->back()->with('error', 'Invalid action');
        }

        $application->save();

        $actionText = ucfirst($action);
        return redirect()->route('vc.dashboard')->with('success', "Application {$actionText} successfully");
    }

    /**
     * Get VC statistics
     */
    private function getVcStatistics($vcEmployeeNo)
    {
        // VC has access to ALL applications in the system
        $total = VacationLeave::count();

        $pending = VacationLeave::where('process_state', 'vc_approve')
            ->where('status', 'submitted')
            ->count();

        $needs_attention = VacationLeave::where('process_state', 'vc_approve')
            ->where('status', 'submitted')
            ->where('created_at', '<=', now()->subDays(3))
            ->count();

        $approved = VacationLeave::where('process_state', 'ma_finalize')
            ->where('status', 'submitted')
            ->count();

        return [
            'total' => $total,
            'pending' => $pending,
            'needs_attention' => $needs_attention,
            'approved' => $approved
        ];
    }

    /**
     * Show employee information for VC to view and update
     */
    public function showEmployee($employeeNo)
    {
        $vcEmployeeNo = $this->vcEmployeeNo;
        
        // VC has access to all employees
        $employee = Employee::where('employee_no', $employeeNo)->first();

        if (!$employee) {
            return redirect()->route('vc.dashboard')->with('error', 'Employee not found');
        }

        return view('vc.employee_info', compact('employee', 'vcEmployeeNo'));
    }

    /**
     * Update employee information
     */
    public function updateEmployee(Request $request, $employeeNo)
    {
        $vcEmployeeNo = $this->vcEmployeeNo;
        
        // VC has access to all employees
        $employee = Employee::where('employee_no', $employeeNo)->first();

        if (!$employee) {
            return redirect()->route('vc.dashboard')->with('error', 'Employee not found');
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

        return redirect()->route('vc.employee.show', $employeeNo)
            ->with('success', 'Employee information updated successfully');
    }

    /**
     * Export leave applications for university
     */
    public function export(Request $request)
    {
        $vcEmployeeNo = $this->vcEmployeeNo;
        
        // VC can export ALL applications in the system
        $applications = VacationLeave::with(['employee', 'travels'])
            ->orderBy('created_at', 'desc')
            ->get();

        // TODO: Implement CSV/Excel export
        return response()->json([
            'data' => $applications->toArray(),
            'message' => 'Export functionality to be implemented'
        ]);
    }
}
