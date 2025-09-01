@extends('layouts.public')

@section('title', 'Employee Information - Dean Dashboard')

@section('content')
<div class="container-fluid mt-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="mb-0">
                                <i class="bi bi-person-badge"></i> Employee Information (Dean View)
                            </h2>
                            <p class="mb-0">{{ $employee->full_name }} (Employee #{{ $employee->employee_no }})</p>
                        </div>
                        <div>
                            <a href="{{ route('dean.dashboard') }}" class="btn btn-light">
                                <i class="bi bi-arrow-left"></i> Back to Dean Dashboard
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form action="{{ route('dean.employee.update', $employee->employee_no) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="row">
            <!-- Personal Information -->
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="bi bi-person"></i> Personal Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="first_name" class="form-label">First Name</label>
                                <input type="text" class="form-control" id="first_name" name="first_name" value="{{ old('first_name', $employee->first_name) }}">
                            </div>
                            <div class="col-md-6">
                                <label for="middle_name" class="form-label">Middle Name</label>
                                <input type="text" class="form-control" id="middle_name" name="middle_name" value="{{ old('middle_name', $employee->middle_name) }}">
                            </div>
                            <div class="col-md-6">
                                <label for="last_name" class="form-label">Last Name *</label>
                                <input type="text" class="form-control" id="last_name" name="last_name" value="{{ old('last_name', $employee->last_name) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label for="initials" class="form-label">Initials</label>
                                <input type="text" class="form-control" id="initials" name="initials" value="{{ old('initials', $employee->initials) }}">
                            </div>
                            <div class="col-md-6">
                                <label for="date_of_birth" class="form-label">Date of Birth</label>
                                <input type="date" class="form-control" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth', $employee->date_of_birth) }}">
                            </div>
                            <div class="col-md-6">
                                <label for="gender" class="form-label">Gender</label>
                                <select class="form-select" id="gender" name="gender">
                                    <option value="">Select Gender</option>
                                    <option value="Male" {{ old('gender', $employee->gender) == 'Male' ? 'selected' : '' }}>Male</option>
                                    <option value="Female" {{ old('gender', $employee->gender) == 'Female' ? 'selected' : '' }}>Female</option>
                                    <option value="Other" {{ old('gender', $employee->gender) == 'Other' ? 'selected' : '' }}>Other</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="national_id" class="form-label">National ID</label>
                                <input type="text" class="form-control" id="national_id" name="national_id" value="{{ old('national_id', $employee->national_id) }}">
                            </div>
                            <div class="col-md-6">
                                <label for="passport_number" class="form-label">Passport Number</label>
                                <input type="text" class="form-control" id="passport_number" name="passport_number" value="{{ old('passport_number', $employee->passport_number) }}">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Information -->
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="bi bi-telephone"></i> Contact Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="mobile_no" class="form-label">Mobile Number</label>
                                <input type="text" class="form-control" id="mobile_no" name="mobile_no" value="{{ old('mobile_no', $employee->mobile_no) }}">
                            </div>
                            <div class="col-md-6">
                                <label for="home_phone" class="form-label">Home Phone</label>
                                <input type="text" class="form-control" id="home_phone" name="home_phone" value="{{ old('home_phone', $employee->home_phone) }}">
                            </div>
                            <div class="col-md-12">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $employee->email) }}">
                            </div>
                            <div class="col-md-6">
                                <label for="emergency_contact_name" class="form-label">Emergency Contact Name</label>
                                <input type="text" class="form-control" id="emergency_contact_name" name="emergency_contact_name" value="{{ old('emergency_contact_name', $employee->emergency_contact_name) }}">
                            </div>
                            <div class="col-md-6">
                                <label for="emergency_contact_phone" class="form-label">Emergency Contact Phone</label>
                                <input type="text" class="form-control" id="emergency_contact_phone" name="emergency_contact_phone" value="{{ old('emergency_contact_phone', $employee->emergency_contact_phone) }}">
                            </div>
                            <div class="col-md-12">
                                <label for="emergency_contact_relationship" class="form-label">Emergency Contact Relationship</label>
                                <input type="text" class="form-control" id="emergency_contact_relationship" name="emergency_contact_relationship" value="{{ old('emergency_contact_relationship', $employee->emergency_contact_relationship) }}">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Address Information -->
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="bi bi-geo-alt"></i> Address Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label for="permanent_address" class="form-label">Permanent Address</label>
                                <textarea class="form-control" id="permanent_address" name="permanent_address" rows="3">{{ old('permanent_address', $employee->permanent_address) }}</textarea>
                            </div>
                            <div class="col-md-12">
                                <label for="current_address" class="form-label">Current Address</label>
                                <textarea class="form-control" id="current_address" name="current_address" rows="3">{{ old('current_address', $employee->current_address) }}</textarea>
                            </div>
                            <div class="col-md-6">
                                <label for="city" class="form-label">City</label>
                                <input type="text" class="form-control" id="city" name="city" value="{{ old('city', $employee->city) }}">
                            </div>
                            <div class="col-md-6">
                                <label for="state_province" class="form-label">State/Province</label>
                                <input type="text" class="form-control" id="state_province" name="state_province" value="{{ old('state_province', $employee->state_province) }}">
                            </div>
                            <div class="col-md-6">
                                <label for="postal_code" class="form-label">Postal Code</label>
                                <input type="text" class="form-control" id="postal_code" name="postal_code" value="{{ old('postal_code', $employee->postal_code) }}">
                            </div>
                            <div class="col-md-6">
                                <label for="country" class="form-label">Country</label>
                                <input type="text" class="form-control" id="country" name="country" value="{{ old('country', $employee->country) }}">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Employment Information -->
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="bi bi-briefcase"></i> Employment Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label for="designation" class="form-label">Designation</label>
                                <input type="text" class="form-control" id="designation" name="designation" value="{{ old('designation', $employee->designation) }}">
                            </div>
                            <div class="col-md-12">
                                <label for="department" class="form-label">Department</label>
                                <input type="text" class="form-control" id="department" name="department" value="{{ old('department', $employee->department) }}">
                            </div>
                            <div class="col-md-12">
                                <label for="faculty" class="form-label">Faculty</label>
                                <input type="text" class="form-control" id="faculty" name="faculty" value="{{ old('faculty', $employee->faculty) }}">
                            </div>
                            <div class="col-md-6">
                                <label for="date_of_appointment" class="form-label">Date of Appointment</label>
                                <input type="date" class="form-control" id="date_of_appointment" name="date_of_appointment" value="{{ old('date_of_appointment', $employee->date_of_appointment) }}">
                            </div>
                            <div class="col-md-6">
                                <label for="date_of_confirmation" class="form-label">Date of Confirmation</label>
                                <input type="date" class="form-control" id="date_of_confirmation" name="date_of_confirmation" value="{{ old('date_of_confirmation', $employee->date_of_confirmation) }}">
                            </div>
                            <div class="col-md-6">
                                <label for="employment_status" class="form-label">Employment Status</label>
                                <input type="text" class="form-control" id="employment_status" name="employment_status" value="{{ old('employment_status', $employee->employment_status) }}">
                            </div>
                            <div class="col-md-6">
                                <label for="employment_type" class="form-label">Employment Type</label>
                                <input type="text" class="form-control" id="employment_type" name="employment_type" value="{{ old('employment_type', $employee->employment_type) }}">
                            </div>
                            <div class="col-md-12">
                                <label for="basic_salary" class="form-label">Basic Salary</label>
                                <input type="number" class="form-control" id="basic_salary" name="basic_salary" value="{{ old('basic_salary', $employee->basic_salary) }}" step="0.01" min="0">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Academic/Professional Information -->
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="bi bi-mortarboard"></i> Academic/Professional Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label for="highest_qualification" class="form-label">Highest Qualification</label>
                                <input type="text" class="form-control" id="highest_qualification" name="highest_qualification" value="{{ old('highest_qualification', $employee->highest_qualification) }}">
                            </div>
                            <div class="col-md-12">
                                <label for="institution" class="form-label">Institution</label>
                                <input type="text" class="form-control" id="institution" name="institution" value="{{ old('institution', $employee->institution) }}">
                            </div>
                            <div class="col-md-6">
                                <label for="graduation_year" class="form-label">Graduation Year</label>
                                <input type="number" class="form-control" id="graduation_year" name="graduation_year" value="{{ old('graduation_year', $employee->graduation_year) }}" min="1900" max="{{ date('Y') + 10 }}">
                            </div>
                            <div class="col-md-12">
                                <label for="specializations" class="form-label">Specializations</label>
                                <textarea class="form-control" id="specializations" name="specializations" rows="3">{{ old('specializations', $employee->specializations) }}</textarea>
                            </div>
                            <div class="col-md-12">
                                <label for="professional_memberships" class="form-label">Professional Memberships</label>
                                <textarea class="form-control" id="professional_memberships" name="professional_memberships" rows="3">{{ old('professional_memberships', $employee->professional_memberships) }}</textarea>
                            </div>
                            <div class="col-md-12">
                                <label for="awards_achievements" class="form-label">Awards & Achievements</label>
                                <textarea class="form-control" id="awards_achievements" name="awards_achievements" rows="3">{{ old('awards_achievements', $employee->awards_achievements) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bank Information & Notes -->
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="bi bi-bank"></i> Bank Information & Notes</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label for="bank_name" class="form-label">Bank Name</label>
                                <input type="text" class="form-control" id="bank_name" name="bank_name" value="{{ old('bank_name', $employee->bank_name) }}">
                            </div>
                            <div class="col-md-12">
                                <label for="bank_branch" class="form-label">Bank Branch</label>
                                <input type="text" class="form-control" id="bank_branch" name="bank_branch" value="{{ old('bank_branch', $employee->bank_branch) }}">
                            </div>
                            <div class="col-md-6">
                                <label for="account_number" class="form-label">Account Number</label>
                                <input type="text" class="form-control" id="account_number" name="account_number" value="{{ old('account_number', $employee->account_number) }}">
                            </div>
                            <div class="col-md-6">
                                <label for="account_holder_name" class="form-label">Account Holder Name</label>
                                <input type="text" class="form-control" id="account_holder_name" name="account_holder_name" value="{{ old('account_holder_name', $employee->account_holder_name) }}">
                            </div>
                            <div class="col-md-12">
                                <label for="notes" class="form-label">Notes</label>
                                <textarea class="form-control" id="notes" name="notes" rows="4">{{ old('notes', $employee->notes) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Submit Buttons -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('dean.dashboard') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Cancel
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-save"></i> Update Employee Information
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection




