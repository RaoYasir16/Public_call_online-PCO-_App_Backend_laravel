@if($notifications->count() > 0)
    @foreach($notifications as $notification)
        @include('admin.notifications.partials.notification-item', ['notification' => $notification])
    @endforeach
    
    <!-- Pagination -->
    @if($notifications->hasPages())
        {{ $notifications->links('admin.layouts.partials.pagination') }}
    @endif
@else
    <div class="text-center py-4">
        <i class="ti ti-bell-off text-muted" style="font-size: 3rem;"></i>
        <p class="mt-2 text-muted">No notifications found</p>
    </div>
@endif
