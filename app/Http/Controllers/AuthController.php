<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Import the Auth facade for authentication
use Illuminate\Support\Facades\Session; // Import the Session facade for session management

class AuthController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLoginForm()
    {
        // If a user is already authenticated, redirect them to the main leaves index page.
        if (Auth::guard('employee')->check()) { // Check if 'employee' guard is authenticated
            return redirect()->route('leaves.index');
        }
        // Otherwise, display the login form.
        return view('auth.login');
    }

    /**
     * Handle user login.
     */
    public function login(Request $request)
    {
        // Validate the incoming login credentials (email and password).
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Attempt to log in the user using the 'employee' guard.
        // Auth::guard('employee')->attempt() tries to match credentials against the 'employees' provider.
        if (Auth::guard('employee')->attempt($credentials, $request->boolean('remember'))) {
            // If authentication is successful, regenerate the session to prevent session fixation attacks.
            $request->session()->regenerate();

            // Get the authenticated employee model instance.
            $employee = Auth::guard('employee')->user();

            // Determine the user's role based on their designation for session-based role management.
            // This maps the employee's designation to a simplified role string used throughout the application.
            $role = 'Applicant'; // Default role for general employees
            switch ($employee->designation) {
                case 'MA':
                    $role = 'MA';
                    break;
                case 'HOD':
                    $role = 'HOD';
                    break;
                case 'Dean':
                    $role = 'Dean';
                    break;
                case 'VC':
                    $role = 'VC';
                    break;
                case 'Registrar': // Although Registrar/Bursar are removed from main path, keep for role view
                    $role = 'Registrar';
                    break;
                case 'Bursar': // Although Registrar/Bursar are removed from main path, keep for role view
                    $role = 'Bursar';
                    break;
                // Add more cases for other specific roles if needed (e.g., 'Admin', 'Faculty')
            }

            // Store the determined role and the employee's ID in the session.
            // These session variables are used by the LeaveController for role-based logic and form pre-filling.
            Session::put('current_role', $role);
            Session::put('current_employee_id', $employee->id);

            // Redirect the user to their intended URL (or to 'leaves.index' if no intended URL is set).
            return redirect()->intended(route('leaves.index'))->with('success', 'Logged in successfully!');
        }

        // If authentication fails, redirect back to the login form with an error message.
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email'); // Keep only the email input value
    }

    /**
     * Log the user out of the application.
     */
    public function logout(Request $request)
    {
        // Log out the user from the 'employee' guard.
        Auth::guard('employee')->logout();

        // Invalidate the current session and regenerate the CSRF token.
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Clear the custom session variables used for role management.
        Session::forget('current_role');
        Session::forget('current_employee_id');

        // Redirect to the homepage (which will now be the login page) with a success message.
        return redirect('/')->with('success', 'You have been logged out.');
    }
}