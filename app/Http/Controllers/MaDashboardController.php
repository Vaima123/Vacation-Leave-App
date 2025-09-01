<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\VacationLeave;
use App\Services\ProcessStateService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MaDashboardController extends Controller
{
    /**
     * Hardcoded MA employee number
     * TODO: In production, replace with Auth::user()->employee_no
     */
    private $maEmployeeNo = 10390;

    /**
     * Display MA dashboard with filtered leave applications
     */
    public function index()
    {
        $maEmployeeNo = $this->maEmployeeNo;
        
        // Create a dummy MA object since we're not validating against employees table
        $ma = (object) [
            'employee_no' => $maEmployeeNo,
            'full_name' => 'MA User (Employee #' . $maEmployeeNo . ')'
        ];

        // Get all employees managed by this MA
        $managedEmployees = Employee::managedBy($maEmployeeNo)->get();
        
        // Get leave applications for managed employees with specific status and process state
        $leaveApplications = VacationLeave::forMa($maEmployeeNo)
            ->where('status', 'submitted')
            ->where('process_state', 'process_in_ma')
            ->with(['employee', 'travels'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Get statistics
        $statistics = $this->getMaStatistics($maEmployeeNo);
        
        // Group applications by process state
        $applicationsByState = $this->groupApplicationsByState($leaveApplications);

        return view('ma.dashboard', compact(
            'ma',
            'managedEmployees',
            'leaveApplications',
            'statistics',
            'applicationsByState'
        ));
    }

    /**
     * Show detailed view of a specific leave application
     */
    public function show($id)
    {
        $maEmployeeNo = $this->maEmployeeNo;
        
        $leaveApplication = VacationLeave::forMa($maEmployeeNo)
            ->where('status', 'submitted')
            ->where('process_state', 'process_in_ma')
            ->with(['employee', 'department', 'faculty', 'travels'])
            ->findOrFail($id);

        return view('leaves.comprehensive_show', compact('leaveApplication'));
    }

    /**
     * Process leave application (approve/reject/return)
     */
    public function process(Request $request, $id)
    {
        $maEmployeeNo = $this->maEmployeeNo;
        
        $request->validate([
            'action' => 'required|in:approve,reject,return',
            'comments' => 'required|string|max:1000'
        ]);

        $leaveApplication = VacationLeave::forMa($maEmployeeNo)
            ->where('status', 'submitted')
            ->where('process_state', 'process_in_ma')
            ->findOrFail($id);

        $action = $request->action;
        $comments = $request->comments;

        switch ($action) {
            case 'approve':
                if ($leaveApplication->canTransitionTo(ProcessStateService::HOD_PROCESS)) {
                    $leaveApplication->updateProcessState(
                        ProcessStateService::HOD_PROCESS, 
                        $comments, 
                        'ma'
                    );
                    $message = 'Application approved and forwarded to HOD';
                } else {
                    return redirect()->back()->with('error', 'Invalid state transition');
                }
                break;

            case 'reject':
                if ($leaveApplication->canTransitionTo(ProcessStateService::RETURNED_EDIT)) {
                    $leaveApplication->updateProcessState(
                        ProcessStateService::RETURNED_EDIT, 
                        $comments, 
                        'ma'
                    );
                    $message = 'Application rejected and returned for editing';
                } else {
                    return redirect()->back()->with('error', 'Invalid state transition');
                }
                break;

            case 'return':
                if ($leaveApplication->canTransitionTo(ProcessStateService::RETURNED_EDIT)) {
                    $leaveApplication->updateProcessState(
                        ProcessStateService::RETURNED_EDIT, 
                        $comments, 
                        'ma'
                    );
                    $message = 'Application returned for editing';
                } else {
                    return redirect()->back()->with('error', 'Invalid state transition');
                }
                break;

            default:
                return redirect()->back()->with('error', 'Invalid action');
        }

        return redirect()->route('ma.dashboard')->with('success', $message);
    }

    /**
     * Final review and approval by MA
     */
    public function finalReview(Request $request, $id)
    {
        $maEmployeeNo = $this->maEmployeeNo;
        
        $request->validate([
            'comments' => 'required|string|max:1000'
        ]);

        $leaveApplication = VacationLeave::forMa($maEmployeeNo)
            ->where('status', 'submitted')
            ->where('process_state', 'process_in_ma')
            ->findOrFail($id);

        if ($leaveApplication->canTransitionTo(ProcessStateService::MA_FINALIZE)) {
            $leaveApplication->updateProcessState(
                ProcessStateService::MA_FINALIZE, 
                $request->comments, 
                'ma'
            );
            
            return redirect()->route('ma.dashboard')
                ->with('success', 'Application finalized successfully');
        }

        return redirect()->back()->with('error', 'Invalid state transition');
    }

    /**
     * Get MA's personal leave applications
     */
    public function personal()
    {
        $maEmployeeNo = $this->maEmployeeNo;
        
        $personalLeaves = VacationLeave::where('employee_no', $maEmployeeNo)
            ->with(['travels'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('ma.personal', compact('personalLeaves', 'maEmployeeNo'));
    }

    /**
     * Test method to debug MA filtering
     */
    public function test()
    {
        $maEmployeeNo = $this->maEmployeeNo;
        
        // Create a dummy MA object since we're not validating against employees table
        $ma = (object) [
            'employee_no' => $maEmployeeNo,
            'full_name' => 'MA User (Employee #' . $maEmployeeNo . ')'
        ];
        
        // Get all employees managed by this MA using the correct query
        $managedEmployees = Employee::where('assign_ma_user_id', $maEmployeeNo)->get();
        
        // Get leave applications for managed employees with specific status and process state
        $leaveApplications = VacationLeave::whereIn('employee_no', $managedEmployees->pluck('employee_no'))
            ->where('status', 'submitted')
            ->where('process_state', 'process_in_ma')
            ->get();
        
        // Get all employees in the database
        $allEmployees = Employee::all();
        
        return response()->json([
            'ma_details' => $ma,
            'managed_employees' => $managedEmployees,
            'leave_applications' => $leaveApplications,
            'all_employees' => $allEmployees,
            'test_query' => "SELECT * FROM employees WHERE assign_ma_user_id = {$maEmployeeNo}",
            'filtered_query' => "SELECT v.* FROM vacation_leave_requests v JOIN employees e ON v.employee_no = e.employee_no WHERE e.assign_ma_user_id = {$maEmployeeNo} AND v.status = 'submitted' AND v.process_state = 'process_in_ma'"
        ]);
    }

    /**
     * Get statistics for MA dashboard
     */
    private function getMaStatistics($maEmployeeNo)
    {
        $totalApplications = VacationLeave::forMa($maEmployeeNo)
            ->where('status', 'submitted')
            ->where('process_state', 'process_in_ma')
            ->count();
        $pendingApplications = VacationLeave::forMa($maEmployeeNo)
            ->where('status', 'submitted')
            ->where('process_state', 'process_in_ma')
            ->pending()
            ->count();
        $needsAttention = VacationLeave::forMa($maEmployeeNo)
            ->where('status', 'submitted')
            ->where('process_state', 'process_in_ma')
            ->needsMaAttention()
            ->count();
        $finalizedApplications = VacationLeave::forMa($maEmployeeNo)
            ->where('status', 'submitted')
            ->where('process_state', 'process_in_ma')
            ->byProcessState(ProcessStateService::MA_FINALIZE)
            ->count();

        return [
            'total' => $totalApplications,
            'pending' => $pendingApplications,
            'needs_attention' => $needsAttention,
            'finalized' => $finalizedApplications
        ];
    }

    /**
     * Group applications by process state for dashboard display
     */
    private function groupApplicationsByState($applications)
    {
        $grouped = [];
        
        foreach (ProcessStateService::getAllProcessStates() as $state) {
            $grouped[$state] = $applications->where('process_state', $state);
        }
        
        return $grouped;
    }

        /**
     * Export leave applications for managed employees
     */
    public function export(Request $request)
    {
        $maEmployeeNo = $this->maEmployeeNo;
        
        $applications = VacationLeave::forMa($maEmployeeNo)
            ->where('status', 'submitted')
            ->where('process_state', 'process_in_ma')
            ->with(['employee', 'travels'])
            ->orderBy('created_at', 'desc')
            ->get();

        // TODO: Implement CSV/Excel export
        return response()->json([
            'data' => $applications->toArray(),
            'message' => 'Export functionality to be implemented'
        ]);
    }

    /**
     * Show employee information for MA to view and update
     */
    public function showEmployee($employeeNo)
    {
        $maEmployeeNo = $this->maEmployeeNo;
        
        // Verify this employee is managed by the current MA
        $employee = Employee::where('employee_no', $employeeNo)
            ->where('assign_ma_user_id', $maEmployeeNo)
            ->first();

        if (!$employee) {
            return redirect()->route('ma.dashboard')->with('error', 'Employee not found or not managed by you');
        }

        return view('ma.employee_info', compact('employee', 'maEmployeeNo'));
    }

    /**
     * Update employee information
     */
    public function updateEmployee(Request $request, $employeeNo)
    {
        $maEmployeeNo = $this->maEmployeeNo;
        
        // Verify this employee is managed by the current MA
        $employee = Employee::where('employee_no', $employeeNo)
            ->where('assign_ma_user_id', $maEmployeeNo)
            ->first();

        if (!$employee) {
            return redirect()->route('ma.dashboard')->with('error', 'Employee not found or not managed by you');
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

        return redirect()->route('ma.employee.show', $employeeNo)
            ->with('success', 'Employee information updated successfully');
    }
}
