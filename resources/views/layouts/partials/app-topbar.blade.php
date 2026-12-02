{{--
    Top bar of the app shell (layouts/app.blade.php): the sidebar toggles and the user menu (Bootstrap dropdown).
    The hamburger shows below lg (off-canvas sidebar); the collapse toggle at lg and up (icons-only sidebar).
--}}
@php
    $user = auth()->user();
    $initials = $user
        ? collect(preg_split('/\s+/', trim($user->name)))->filter()->take(2)->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))->implode('')
        : '';
    $role = $user ? $user->loadMissing('roles')->roles->pluck('name')->first() : null;
@endphp
<header class="am-topbar">
    <button type="button" class="am-icon-btn d-lg-none" data-am-sidebar-open aria-controls="am-sidebar" aria-expanded="false" aria-label="Open menu">
        <i class="bi bi-list" aria-hidden="true"></i>
    </button>
    <button type="button" class="am-icon-btn d-none d-lg-inline-flex" data-am-sidebar-collapse aria-controls="am-sidebar" aria-pressed="false" aria-label="Collapse sidebar">
        <i class="bi bi-layout-sidebar" aria-hidden="true"></i>
    </button>

    @auth
        <div class="dropdown am-user">
            <button type="button" class="am-avatar-btn" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Account menu for {{ $user->name }}">
                <span class="am-avatar">{{ $initials ?: '?' }}</span>
            </button>
            <div class="dropdown-menu dropdown-menu-end am-user-menu">
                <div class="px-3 pt-1 pb-2">
                    <div class="am-user-name">{{ $user->name }}</div>
                    <div class="am-user-role">{{ $role ? \Illuminate\Support\Str::headline($role) : 'User' }}</div>
                </div>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="{{ route('profile.edit') }}">
                    <i class="bi bi-person" aria-hidden="true"></i> Profile
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="dropdown-item">
                        <i class="bi bi-box-arrow-right" aria-hidden="true"></i> Log Out
                    </button>
                </form>
            </div>
        </div>
    @endauth
</header>
