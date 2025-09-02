<li class="nav-item dropdown-notifications navbar-dropdown dropdown me-3 me-xl-1">
    <a
        class="nav-link dropdown-toggle hide-arrow"
        href="javascript:void(0);"
        data-bs-toggle="dropdown"
        data-bs-auto-close="outside"
        aria-expanded="false">
        <i class="ti ti-bell ti-md"></i>
        <span class="badge bg-danger rounded-circle badge-notifications" id="notification-badge" style="width: 8px; height: 8px; padding: 0; min-width: 8px; font-size: 0;"></span>
    </a>
    <ul class="dropdown-menu dropdown-menu-end py-0">
        <li class="dropdown-menu-header border-bottom">
            <div class="dropdown-header d-flex align-items-center py-3">
                <h5 class="text-body mb-0 me-auto">Notifications</h5>
                <a
                    href="javascript:void(0)"
                    class="dropdown-notifications-all text-body"
                    data-bs-toggle="tooltip"
                    data-bs-placement="top"
                    title="Mark all as read"
                    id="mark-all-read-btn"
                ><i class="ti ti-mail-opened fs-4"></i
                    ></a>
            </div>
        </li>
        <li class="dropdown-notifications-list scrollable-container">
            <ul class="list-group list-group-flush" id="notifications-list">
                <!-- Notifications will be loaded here dynamically -->
                <li class="list-group-item text-center py-3">
                    <div class="text-muted">
                        <i class="ti ti-loader ti-spin me-2"></i>
                        Loading notifications...
                    </div>
                </li>
            </ul>
        </li>
        <li class="dropdown-menu-footer border-top">
            <a
                href="{{ route('admin.notifications.index') }}"
                class="dropdown-item d-flex justify-content-center text-primary p-2 h-px-40 mb-1 align-items-center">
                View all notifications
            </a>
        </li>
    </ul>
</li>


