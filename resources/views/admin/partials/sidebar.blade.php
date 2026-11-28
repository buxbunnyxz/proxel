<aside class="d-sidebar">
    <div class="brand">
        <div class="brand-logo">
            <svg viewBox="0 0 36 36" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path fill="#ffffff"
                    d="M14.747 9.125c.527-1.426 1.736-2.573 3.317-2.573c1.643 0 2.792 1.085 3.318 2.573l6.077 16.867c.186.496.248.931.248 1.147c0 1.209-.992 2.046-2.139 2.046c-1.303 0-1.954-.682-2.264-1.611l-.931-2.915h-8.62l-.93 2.884c-.31.961-.961 1.642-2.232 1.642c-1.24 0-2.294-.93-2.294-2.17c0-.496.155-.868.217-1.023l6.233-16.867zm.34 11.256h5.891l-2.883-8.992h-.062l-2.946 8.992z" />
            </svg>
        </div>
        <div class="brand-text">
            <div class="brand-name">Proxel</div>
            <div class="brand-tag">Admin</div>
        </div>
    </div>

    <nav class="nav-section">
        <div class="nav-label">Workspace</div>
        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}"
            href="{{ route('admin.dashboard') }}">
            <svg viewBox="0 0 24 24">
                <path d="M3 12 12 3l9 9" />
                <path d="M5 10v10h14V10" />
            </svg>
            <span>Dashboard</span>
        </a>
        <a class="nav-link {{ request()->routeIs('admin.service_requests', 'admin.service_request.*', 'admin.commercial_requests', 'admin.commercial_request.*') ? 'is-active' : '' }}"
            href="{{ route('admin.service_requests') }}">
            <svg viewBox="0 0 24 24">
                <rect x="3" y="4" width="18" height="16" rx="2" />
                <path d="M7 10h10M7 14h7" />
            </svg>
            <span>Service requests</span>
        </a>
        @if (Auth::user()->user_rank >= 2)
            <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'is-active' : '' }}"
                href="{{ route('admin.users.index') }}">
                <svg viewBox="0 0 24 24">
                    <circle cx="9" cy="8" r="4" />
                    <path d="M2 21v-2a6 6 0 0 1 6-6h2a6 6 0 0 1 6 6v2M17 11h5M19.5 8.5v5" />
                </svg>
                <span>Users</span>
            </a>
        @endif
        <a class="nav-link {{ request()->routeIs('admin.zipcodes.*') ? 'is-active' : '' }}"
            href="{{ route('admin.zipcodes.index') }}">
            <svg viewBox="0 0 24 24">
                <path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11z" />
                <circle cx="12" cy="10" r="2.5" />
            </svg>
            <span>Zip codes</span>
        </a>
        <a class="nav-link {{ request()->routeIs('admin.brands.*') ? 'is-active' : '' }}"
            href="{{ route('admin.brands.index') }}">
            <svg viewBox="0 0 24 24">
                <path d="M20.59 13.41 12 22l-8.59-8.59a2 2 0 0 1 0-2.82L12 2l8.59 8.59a2 2 0 0 1 0 2.82z" />
                <circle cx="12" cy="9" r="1.5" />
            </svg>
            <span>Brands</span>
        </a>
        <a class="nav-link {{ request()->routeIs('admin.appliance_types.*') ? 'is-active' : '' }}"
            href="{{ route('admin.appliance_types.index') }}">
            <svg viewBox="0 0 24 24">
                <rect x="4" y="3" width="16" height="18" rx="2" />
                <path d="M4 10h16" />
                <circle cx="9" cy="6.5" r=".8" />
                <circle cx="12" cy="15.5" r="2.5" />
            </svg>
            <span>Appliance types</span>
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="workspace">
            <div class="workspace-avatar">
                {{ strtoupper(substr(Auth::user()->name ?? (Auth::user()->email ?? 'U'), 0, 2)) }}</div>
            <div class="workspace-text">
                <div class="workspace-name">{{ Auth::user()->name ?? 'Admin' }}</div>
                <div class="workspace-role">admin</div>
            </div>
        </div>
    </div>
</aside>
