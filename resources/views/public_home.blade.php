@extends('layouts.public')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0 rounded-lg">
                <div class="card-header bg-primary text-white text-center">
                    <h2 class="fw-light my-4">University Leave App</h2>
                </div>
                <div class="card-body text-center">
                    <p class="lead mb-4">Access your leave application directly using your employee number</p>
                    
                    <div class="mb-4">
                        <h5>Quick Access</h5>
                        <p class="text-muted">Enter your employee number in the URL:</p>
                        <code>{{ url('/leaves/YOUR_EMPLOYEE_NUMBER') }}</code>
                        <p class="text-muted mt-2">Example: <a href="{{ url('/leaves/1054') }}">{{ url('/leaves/1054') }}</a></p>
                    </div>

                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="card border-light">
                                <div class="card-body">
                                    <h6 class="card-title">For Employees</h6>
                                    <p class="card-text">Apply for leave directly using your employee number</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-light">
                                <div class="card-body">
                                    <h6 class="card-title">Direct Access</h6>
                                    <p class="card-text">No login required. Access your leave applications directly.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center py-3">
                    <div class="small">
                        <p>Direct access system - No registration or login required</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
