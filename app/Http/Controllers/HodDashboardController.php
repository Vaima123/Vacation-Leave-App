<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Employee;
use App\Models\VacationLeave;
use App\Models\DepartmentHead;
use App\Services\ProcessStateService;
use App\Services\ReferenceNumberService;

class HodDashboardController extends Controller
{
    /**
     * Hardcoded HOD employee number
     * TODO: In production, replace with Auth::user()->employee_no
     */
    private $hodEmployeeNo = 5908;

    /**
     * Display HOD dashboard
     */
    public function index()
    {
        $hodEmployeeNo = $this->hodEmployeeNo;
        
        // Get HOD's department_id from department_heads table
        $hodDepartment = DepartmentHead::active()
            ->byEmployeeNumber($hodEmployeeNo)
            ->first();

        if (!$hodDepartment) {
            return redirect()->back()->with('error', 'HOD department not found or inactive');
        }

        $departmentId = $hodDepartment->department_id;

        // Create a dummy HOD object for display
        $hod = (object) [
            'employee_no' => $hodEmployeeNo,
            'full_name' => 'HOD User (Employee #' . $hodEmployeeNo . ')',
            'department_id' => $departmentId
        ];

        // Get all employees in the same department as HOD
        $departmentEmployees = Employee::where('department_id', $departmentId)->get();

        // Get leave applications that need HOD processing (only from HOD's department)
        $leaveApplications = VacationLeave::where('process_state', 'hod_process')
            ->where('status', 'submitted')
            ->where('department_id', $departmentId)
            ->with(['employee', 'travels'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Group applications by process state (only from HOD's department)
        $applicationsByState = collect();
        foreach (ProcessStateService::getAllProcessStates() as $state) {
            $applicationsByState[$state] = VacationLeave::where('process_state', $state)
                ->where('status', 'submitted')
                ->where('department_id', $departmentId)
                ->with(['employee', 'travels'])
                ->orderBy('created_at', 'desc')
                ->get();
        }

        // Get statistics
        $statistics = $this->getHodStatistics($hodEmployeeNo, $departmentId);

        return view('hod.dashboard', compact(
            'hod',
            'departmentEmployees',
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
        $hodEmployeeNo = $this->hodEmployeeNo;
        
        // Get HOD's department_id
        $hodDepartment = DepartmentHead::active()
            ->byEmployeeNumber($hodEmployeeNo)
            ->first();

        if (!$hodDepartment) {
            return redirect()->route('hod.dashboard')->with('error', 'HOD department not found');
        }

        $departmentId = $hodDepartment->department_id;
        
        $leaveApplication = VacationLeave::with(['employee', 'department', 'faculty', 'travels'])
            ->where('id', $id)
            ->where('process_state', 'hod_process')
            ->where('status', 'submitted')
            ->where('department_id', $departmentId)
            ->first();

        if (!$leaveApplication) {
            return redirect()->route('hod.dashboard')->with('error', 'Application not found or not in your department');
        }

        return view('leaves.comprehensive_show', compact('leaveApplication'));
    }

    /**
     * Process leave application (approve/reject/return)
     */
    public function process(Request $request, $id)
    {
        $hodEmployeeNo = $this->hodEmployeeNo;
        
        // Get HOD's department_id
        $hodDepartment = DepartmentHead::active()
            ->byEmployeeNumber($hodEmployeeNo)
            ->first();

        if (!$hodDepartment) {
            return redirect()->route('hod.dashboard')->with('error', 'HOD department not found');
        }

        $departmentId = $hodDepartment->department_id;
        
        $application = VacationLeave::where('id', $id)
            ->where('process_state', 'hod_process')
            ->where('status', 'submitted')
            ->where('department_id', $departmentId)
            ->first();

        if (!$application) {
            return redirect()->route('hod.dashboard')->with('error', 'Application not found or not in your department');
        }

        $action = $request->input('action');
        $comments = $request->input('comments');

        switch ($action) {
            case 'approve':
                $application->process_state = 'dean_process';
                $application->hod_comments = $comments;
                $application->hod_processed_at = now();
                break;
                
            case 'return':
                $application->process_state = 'returned_edit';
                $application->hod_comments = $comments;
                $application->hod_processed_at = now();
                break;
                
            case 'reject':
                $application->process_state = 'rejected';
                $application->hod_comments = $comments;
                $application->hod_processed_at = now();
                break;
                
            default:
                return redirect()->back()->with('error', 'Invalid action');
        }

        $application->save();

        $actionText = ucfirst($action);
        return redirect()->route('hod.dashboard')->with('success', "Application {$actionText} successfully");
    }

    /**
     * Get HOD statistics
     */
    private function getHodStatistics($hodEmployeeNo, $departmentId)
    {
        $total = VacationLeave::where('process_state', 'hod_process')
            ->where('status', 'submitted')
            ->where('department_id', $departmentId)
            ->count();

        $pending = VacationLeave::where('process_state', 'hod_process')
            ->where('status', 'submitted')
            ->where('department_id', $departmentId)
            ->count();

        $needs_attention = VacationLeave::where('process_state', 'hod_process')
            ->where('status', 'submitted')
            ->where('department_id', $departmentId)
            ->where('created_at', '<=', now()->subDays(3))
            ->count();

        // Count applications that have moved past HOD processing (approved by HOD)
        $approved = VacationLeave::where('process_state', '!=', 'hod_process')
            ->where('process_state', '!=', 'rejected')
            ->where('status', 'submitted')
            ->where('department_id', $departmentId)
            ->count();

        return [
            'total' => $total,
            'pending' => $pending,
            'needs_attention' => $needs_attention,
            'approved' => $approved
        ];
    }

    /**
     * Show employee information for HOD to view and update
     */
    public function showEmployee($employeeNo)
    {
        $hodEmployeeNo = $this->hodEmployeeNo;
        
        // Get HOD's department_id
        $hodDepartment = DepartmentHead::active()
            ->byEmployeeNumber($hodEmployeeNo)
            ->first();

        if (!$hodDepartment) {
            return redirect()->route('hod.dashboard')->with('error', 'HOD department not found');
        }

        $departmentId = $hodDepartment->department_id;
        
        // Verify this employee is in the same department as HOD
        $employee = Employee::where('employee_no', $employeeNo)
            ->where('department_id', $departmentId)
            ->first();

        if (!$employee) {
            return redirect()->route('hod.dashboard')->with('error', 'Employee not found or not in your department');
        }

        return view('hod.employee_info', compact('employee', 'hodEmployeeNo'));
    }

    /**
     * Update employee information
     */
    public function updateEmployee(Request $request, $employeeNo)
    {
        $hodEmployeeNo = $this->hodEmployeeNo;
        
        // Get HOD's department_id
        $hodDepartment = DepartmentHead::active()
            ->byEmployeeNumber($hodEmployeeNo)
            ->first();

        if (!$hodDepartment) {
            return redirect()->route('hod.dashboard')->with('error', 'HOD department not found');
        }

        $departmentId = $hodDepartment->department_id;
        
        // Verify this employee is in the same department as HOD
        $employee = Employee::where('employee_no', $employeeNo)
            ->where('department_id', $departmentId)
            ->first();

        if (!$employee) {
            return redirect()->route('hod.dashboard')->with('error', 'Employee not found or not in your department');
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

        return redirect()->route('hod.employee.show', $employeeNo)
            ->with('success', 'Employee information updated successfully');
    }

    /**
     * Export leave applications for department
     */
    public function export(Request $request)
    {
        $hodEmployeeNo = $this->hodEmployeeNo;
        
        // Get HOD's department_id
        $hodDepartment = DepartmentHead::active()
            ->byEmployeeNumber($hodEmployeeNo)
            ->first();

        if (!$hodDepartment) {
            return redirect()->route('hod.dashboard')->with('error', 'HOD department not found');
        }

        $departmentId = $hodDepartment->department_id;
        
        $applications = VacationLeave::where('process_state', 'hod_process')
            ->where('status', 'submitted')
            ->where('department_id', $departmentId)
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
