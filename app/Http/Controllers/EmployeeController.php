<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash; // Import the Hash facade for password hashing

class EmployeeController extends Controller
{
    /**
     * Show the form for registering a new employee.
     */
    public function registerForm()
    {
        // Returns the view for employee registration.
        return view('employees.register');
    }

    /**
     * Store a newly registered employee in storage.
     */
    public function store(Request $request)
    {
        // Validate the incoming request data for employee registration.
        $validatedData = $request->validate([
            'employee_id' => 'required|string|max:255|unique:employees,employee_id', // Must be unique
            'full_name' => 'required|string|max:255',
            'designation' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'faculty' => 'required|string|max:255',
            'mobile_number' => 'required|string|max:20',
            'email' => 'required|email|max:255|unique:employees,email', // Must be unique for login
            'category' => ['required', Rule::in(['Academic', 'Executive Officer', 'Academic Support'])],
            'password' => 'required|string|min:8|confirmed', // Password must be at least 8 chars and confirmed
        ]);

        // Hash the password before creating the employee record for security.
        $validatedData['password'] = Hash::make($validatedData['password']);

        // Create a new Employee record in the database.
        Employee::create($validatedData);

        // Redirect back to the registration form with a success message.
        return redirect()->route('employees.register_form')->with('success', 'Employee registered successfully! You can now log in.');
    }
}
