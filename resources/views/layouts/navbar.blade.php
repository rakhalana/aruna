<header class="app-topbar sticky-top">
    <div class="app-topbar-left">
        <button
            class="topbar-menu-btn d-lg-none"
            type="button"
            data-sidebar-open
            aria-controls="sidebarMenu"
            aria-expanded="false"
            aria-label="Buka menu navigasi">
            <i data-lucide="menu" aria-hidden="true"></i>
            <span>Menu</span>
        </button>

        <nav aria-label="Breadcrumb" class="topbar-breadcrumb-nav">
            <ol class="breadcrumb mb-0 p-0 bg-transparent">
                @if(trim(View::yieldContent('title', 'Dashboard')) === 'Dashboard')
                    <li class="breadcrumb-item active" aria-current="page">
                        Dashboard
                    </li>
                @else
                    <li class="breadcrumb-item d-none d-sm-flex">
                        <a href="{{ route('dashboard') }}">Dashboard</a>
                    </li>
                    @hasSection('breadcrumb')
                        @yield('breadcrumb')
                    @else
                        <li class="breadcrumb-item active" aria-current="page">
                            @yield('title')
                        </li>
                    @endif
                @endif
            </ol>
        </nav>
    </div>

    @auth
        @php
            $currentUser = auth()->user();
            $roleLabel = $currentUser->role === 'admin' ? 'Admin Dinas' : 'Kurator';
            $initials = collect(explode(' ', trim($currentUser->name)))
                ->filter()
                ->take(2)
                ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
                ->implode('');
        @endphp

        <div class="app-topbar-right">
            <div class="dropdown">
                <button
                    class="topbar-user-btn"
                    type="button"
                    id="navbarDropdown"
                    data-toggle="dropdown"
                    aria-haspopup="true"
                    aria-expanded="false"
                    aria-label="Menu akun pengguna">
                    <span class="topbar-avatar" aria-hidden="true">{{ $initials ?: 'U' }}</span>
                    <span class="topbar-user-meta d-none d-sm-flex">
                        <span class="topbar-user-name">{{ $currentUser->name }}</span>
                        <span class="topbar-role-badge topbar-role-badge--{{ $currentUser->role }}">
                            {{ $roleLabel }}
                        </span>
                    </span>
                    <i data-lucide="chevron-down" class="topbar-chevron" aria-hidden="true"></i>
                </button>

                <div class="dropdown-menu dropdown-menu-right topbar-dropdown" aria-labelledby="navbarDropdown">
                    <div class="topbar-dropdown-header">
                        <div class="topbar-dropdown-name">{{ $currentUser->name }}</div>
                        <div class="topbar-dropdown-email">{{ $currentUser->email }}</div>
                        <span class="topbar-role-badge topbar-role-badge--{{ $currentUser->role }} mt-2">
                            {{ $roleLabel }}
                        </span>
                    </div>
                    <div class="dropdown-divider my-2"></div>
                    <button
                        type="button"
                        class="dropdown-item topbar-logout-item"
                        data-toggle="modal"
                        data-target="#logoutModal">
                        <i data-lucide="log-out" aria-hidden="true"></i>
                        <span>Keluar (Logout)</span>
                    </button>
                </div>
            </div>
        </div>
    @endauth
</header>

@push('modal')
    @include('modal.auth.logout')
@endpush
