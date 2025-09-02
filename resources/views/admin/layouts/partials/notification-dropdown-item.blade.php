@if($notifications->count() > 0)
    @foreach($notifications as $notification)
        <li class="list-group-item dropdown-notifications-item" data-notification-id="{{ $notification->id }}">
            <div class="d-flex">
                <div class="flex-shrink-0 me-3">
                    <div class="avatar">
                        <span class="avatar-initial rounded-circle bg-label-warning">
                            <i class="ti ti-bell ti-sm"></i>
                        </span>
                    </div>
                </div>
                <div class="flex-grow-1">
                    <h6 class="mb-1">{{ $notification->title }}</h6>
                    <p class="mb-0">{{ Str::limit($notification->message, 50) }}</p>
                    <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                </div>
                <div class="flex-shrink-0 dropdown-notifications-actions">
                    <a href="javascript:void(0)" class="dropdown-notifications-read" onclick="markAsRead({{ $notification->id }})">
                        <span class="badge badge-dot"></span>
                    </a>
                    <a href="javascript:void(0)" class="dropdown-notifications-archive" onclick="markAsRead({{ $notification->id }})">
                        <span class="ti ti-check"></span>
                    </a>
                </div>
            </div>
        </li>
    @endforeach
@else
    <li class="list-group-item text-center py-3">
        <div class="text-muted">No unread notifications</div>
    </li>
@endif
