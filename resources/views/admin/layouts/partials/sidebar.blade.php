<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="{{ route('admin.dashboard')  }}" class="app-brand-link">
              <span class="app-brand-logo demo">
                <svg width="32" height="22" viewBox="0 0 32 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path
                      fill-rule="evenodd"
                      clip-rule="evenodd"
                      d="M0.00172773 0V6.85398C0.00172773 6.85398 -0.133178 9.01207 1.98092 10.8388L13.6912 21.9964L19.7809 21.9181L18.8042 9.88248L16.4951 7.17289L9.23799 0H0.00172773Z"
                      fill="#7367F0"/>
                  <path
                      opacity="0.06"
                      fill-rule="evenodd"
                      clip-rule="evenodd"
                      d="M7.69824 16.4364L12.5199 3.23696L16.5541 7.25596L7.69824 16.4364Z"
                      fill="#161616"/>
                  <path
                      opacity="0.06"
                      fill-rule="evenodd"
                      clip-rule="evenodd"
                      d="M8.07751 15.9175L13.9419 4.63989L16.5849 7.28475L8.07751 15.9175Z"
                      fill="#161616"/>
                  <path
                      fill-rule="evenodd"
                      clip-rule="evenodd"
                      d="M7.77295 16.3566L23.6563 0H32V6.88383C32 6.88383 31.8262 9.17836 30.6591 10.4057L19.7824 22H13.6938L7.77295 16.3566Z"
                      fill="#7367F0"/>
                </svg>
              </span>
            <span class="app-brand-text demo menu-text fw-bold">{{ config('app.name') }}</span>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
        <!-- Dashboards -->
        <li class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <a href="{{ route('admin.dashboard') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-smart-home"></i>
                <div>Dashboard</div>
            </a>
        </li>

        {{--  Freelancer Management  --}}
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Freelancers Management</span>
        </li>
        <li class="menu-item {{ request()->routeIs('admin.freelancer-requests.*') ? 'active' : '' }}">
            <a href="{{ route('admin.freelancer-requests.index') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-users-plus"></i>
                New Requests
            </a>
        </li>
        <li class="menu-item {{ request()->routeIs('admin.freelancer-update-requests.*') ? 'active' : '' }}">
            <a href="{{ route('admin.freelancer-update-requests.index') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-user-exclamation"></i>
                Update Requests
            </a>
        </li>
        <li class="menu-item {{ request()->routeIs('admin.freelancers.*') ? 'active' : '' }}">
            <a href="{{ route('admin.freelancers.index') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-user-cog"></i>
                Freelancers
            </a>
        </li>
        <li class="menu-item {{ request()->routeIs('admin.freelancer-categories.*') ? 'active' : '' }}">
            <a href="{{ route('admin.freelancer-categories.index') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-stack-2"></i>
                Freelancer Categories
            </a>
        </li>

        <!-- Users Management -->
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Users Management</span>
        </li>
        <li class="menu-item {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
            <a href="{{ route('admin.customers.index') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-user-heart"></i>
                Customers
            </a>
        </li>
          <li class="menu-item {{ request()->routeIs('admin.banners.*') ? 'active' : '' }}">
            <a href="{{ route('admin.banners.index') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-user-heart"></i>
                Banners
            </a>
        </li>

        <!-- Admins Management -->
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">System Management</span>
        </li>
        <li class="menu-item {{ request()->routeIs('admin.activities') ? 'active' : '' }}">
            <a href="{{ route('admin.activities') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-clipboard-list"></i>
                Activity Log
            </a>
        </li>
        <li class="menu-item {{ request()->routeIs('admin.system-settings.*') ? 'active open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons ti ti-adjustments-cog"></i>
                <div>System Configuration</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('admin.system-settings.business') ? 'active' : '' }}">
                    <a href="{{ route('admin.system-settings.business') }}" class="menu-link">
                        <div>Business Settings</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('admin.system-settings.content') ? 'active' : '' }}">
                    <a href="{{ route('admin.system-settings.content') }}" class="menu-link">
                        <div>Content</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('admin.system-settings.apps') ? 'active' : '' }}">
                    <a href="{{ route('admin.system-settings.apps') }}" class="menu-link">
                        <div>Apps</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('admin.system-settings.social-login') ? 'active' : '' }}">
                    <a href="{{ route('admin.system-settings.social-login') }}" class="menu-link">
                        <div>Social Login</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('admin.system-settings.notifications') ? 'active' : '' }}">
                    <a href="{{ route('admin.system-settings.notifications') }}" class="menu-link">
                        <div>Notifications</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('admin.system-settings.others') ? 'active' : '' }}">
                    <a href="{{ route('admin.system-settings.others') }}" class="menu-link">
                        <div>Other</div>
                    </a>
                </li>
            </ul>
        </li>

        <!-- Profile Management -->
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Profile Management</span>
        </li>
        <li class="menu-item {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}">
            <a href="{{ route('admin.profile.show') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-user"></i>
                <div>My Profile</div>
            </a>
        </li>
    </ul>
</aside>
