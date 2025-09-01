@props(['employees', 'role' => 'ma'])

<div class="row">
    @foreach($employees as $employee)
    <div class="col-md-3 mb-2">
        <div class="card border h-100">
            <div class="card-body p-2">
                <div class="d-flex align-items-start mb-2">
                    <div class="avatar me-2">
                        <div class="bg-{{ $role === 'ma' ? 'primary' : ($role === 'hod' ? 'info' : ($role === 'dean' ? 'success' : 'dark')) }} text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 35px; height: 35px; font-size: 0.8rem;">
                            {{ substr($employee->initials ?? 'U', 0, 1) }}
                        </div>
                    </div>
                    <div class="flex-grow-1">
                        <h6 class="mb-1" style="font-size: 0.9rem;">{{ $employee->full_name }}</h6>
                        <small class="text-muted d-block" style="font-size: 0.75rem;">#{{ $employee->employee_no }}</small>
                    </div>
                </div>
                
                <div class="row g-1 mb-2">
                    @if($employee->designation)
                    <div class="col-12">
                        <small class="text-muted" style="font-size: 0.7rem;">
                            <i class="bi bi-briefcase"></i> {{ $employee->designation }}
                        </small>
                    </div>
                    @endif
                    @if($employee->department)
                    <div class="col-12">
                        <small class="text-muted" style="font-size: 0.7rem;">
                            <i class="bi bi-building"></i> {{ $employee->department }}
                        </small>
                    </div>
                    @endif
                    @if($employee->email)
                    <div class="col-12">
                        <small class="text-muted" style="font-size: 0.7rem;">
                            <i class="bi bi-envelope"></i> {{ $employee->email }}
                        </small>
                    </div>
                    @endif
                    @if($employee->mobile_no)
                    <div class="col-12">
                        <small class="text-muted" style="font-size: 0.7rem;">
                            <i class="bi bi-phone"></i> {{ $employee->mobile_no }}
                        </small>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
