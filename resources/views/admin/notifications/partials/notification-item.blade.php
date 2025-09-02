@props(['notification'])

<div class="notification-item card mb-3 {{ $notification->status ? 'border-success' : 'border-warning' }} {{ $notification->status ? 'opacity-75' : '' }}" data-notification-id="{{ $notification->id }}">
    <div class="card-body p-3">
        <div class="row">
            <!-- Left Section: Notification Content -->
            <div class="col-md-9">
                <div class="d-flex align-items-start">
                    <div class="flex-shrink-0 me-3">
                        <div class="avatar avatar-lg">
                            <span class="avatar-initial rounded-circle {{ $notification->status ? 'bg-label-success' : 'bg-label-warning' }}">
                                <i class="ti ti-bell"></i>
                            </span>
                        </div>
                    </div>
                    <div class="flex-grow-1">
                        <h6 class="mb-1 fw-semibold {{ $notification->status ? 'text-muted' : 'text-dark' }}">{{ $notification->title }}</h6>
                        <p class="mb-2 text-muted">{{ $notification->description }}</p>
                        <div class="d-flex align-items-center">
                            <span class="badge bg-label-{{ $notification->status ? 'success' : 'warning' }} rounded-pill me-2">
                                <i class="ti ti-{{ $notification->status ? 'check-circle' : 'clock' }} ti-xs me-1"></i>
                                {{ $notification->status ? 'Read' : 'Unread' }}
                            </span>
                            @if($notification->status)
                                <small class="text-success fw-medium">
                                    <i class="ti ti-check ti-xs me-1"></i>
                                    {{ $notification->relative_time }}
                                </small>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Right Section: Time and Actions -->
            <div class="col-md-3 text-md-end">
                <div class="d-flex flex-column align-items-md-end">
                    <small class="text-muted fw-medium mb-2" title="{{ $notification->exact_time }}">{{ $notification->relative_time }}</small>
                    <div class="d-flex gap-2">
                        @if(!$notification->status)
                            <button type="button" class="btn btn-sm btn-outline-success mark-read-btn" data-notification-id="{{ $notification->id }}" title="Mark as read">
                                <i class="ti ti-check ti-sm"></i>
                                <span class="ms-1">Mark as Read</span>
                            </button>
                        @endif
                        <button type="button" class="btn btn-sm btn-outline-danger delete-notification-btn" data-notification-id="{{ $notification->id }}" title="Delete notification">
                            <i class="ti ti-trash ti-sm"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
