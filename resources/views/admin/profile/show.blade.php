@extends('admin.layouts.app')

@section('title', 'Profile')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header -->
    <div class="row">
        <div class="col-xl-12 mb-4 col-lg-12 col-12">
            <div class="card h-100">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0 text-uppercase">
                        My Profile
                        </h5>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="ti ti-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        <!-- Account Details Card -->
        <div class="col-12 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="ti ti-info-circle me-2 text-info"></i>
                        Account Details
                    </h5>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.profile.edit') }}" class="btn btn-primary btn-sm">
                            <i class="ti ti-edit me-1"></i>Edit Profile
                        </a>
                        <a href="{{ route('admin.profile.change-password') }}" class="btn btn-outline-warning btn-sm">
                            <i class="ti ti-lock me-1"></i>Change Password
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="d-flex align-items-center p-3 border rounded">
                                <div class="avatar avatar-sm me-3">
                                    <div class="avatar-initial rounded-circle bg-label-primary">
                                        <i class="ti ti-user"></i>
                                    </div>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Full Name</small>
                                    <span class="fw-semibold">{{ $admin->name }}</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <div class="d-flex align-items-center p-3 border rounded">
                                <div class="avatar avatar-sm me-3">
                                    <div class="avatar-initial rounded-circle bg-label-info">
                                        <i class="ti ti-mail"></i>
                                    </div>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Email Address</small>
                                    <span class="fw-semibold">{{ $admin->email }}</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <div class="d-flex align-items-center p-3 border rounded">
                                <div class="avatar avatar-sm me-3">
                                    <div class="avatar-initial rounded-circle bg-label-success">
                                        <i class="ti ti-calendar"></i>
                                    </div>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Account Created</small>
                                    <span class="fw-semibold">{{ $admin->created_at->format('M j, Y') }}</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <div class="d-flex align-items-center p-3 border rounded">
                                <div class="avatar avatar-sm me-3">
                                    <div class="avatar-initial rounded-circle bg-label-warning">
                                        <i class="ti ti-clock"></i>
                                    </div>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Last Updated</small>
                                    <span class="fw-semibold">{{ $admin->updated_at->format('M j, Y') }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <div class="d-flex align-items-center p-3 border rounded">
                                <div class="avatar avatar-sm me-3">
                                    @if($admin->email_verified_at)
                                        <div class="avatar-initial rounded-circle bg-success">
                                            <i class="ti ti-check text-white"></i>
                                        </div>
                                    @else
                                        <div class="avatar-initial rounded-circle bg-warning">
                                            <i class="ti ti-alert-triangle text-white"></i>
                                        </div>
                                    @endif
                                </div>
                                <div>
                                    <small class="text-muted d-block">Email Verification</small>
                                    @if($admin->email_verified_at)
                                        <span class="fw-semibold text-success">Verified</span>
                                        <br><small class="text-muted">{{ $admin->email_verified_at->format('M j, Y') }}</small>
                                    @else
                                        <span class="fw-semibold text-warning">Not Verified</span>
                                    @endif
                                </div>
                            </div>
                        </div>


                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
