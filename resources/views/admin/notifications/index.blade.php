@extends('admin.layouts.app')

@section('title', 'Notifications')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header -->
    <div class="row">
        <div class="col-xl-12 mb-4 col-lg-12 col-12">
            <div class="card h-100">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0 text-uppercase">
                        Notifications
                        </h5>
                        <button type="button" class="btn btn-primary mark-all-read-btn" id="mark-all-read-btn">
                                <i class="ti ti-mail-opened me-2"></i>
                                Mark All as Read
                            </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Notifications List -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">All Notifications</h5>
                </div>
                <div class="card-body">
                    <div id="notifications-container">
                        @include('admin.notifications.partials.notifications-list', ['notifications' => $notifications])
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection