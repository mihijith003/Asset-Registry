{{--
    Sidebar of the app shell (layouts/app.blade.php). One entry per page, grouped under section headings.
    'can' is the permission the route itself requires (routes/web.php), so a user only sees links they may open;
    a heading is shown only when at least one of its links is. 'active' is the request()->routeIs() pattern.
--}}
@php
    $sections = [
        'Main' => [
            ['route' => 'dashboard', 'active' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'bi-grid-1x2', 'can' => null],
        ],
        'Assets' => [
            ['route' => 'assets.index', 'active' => 'assets.*', 'label' => 'Asset Registry', 'icon' => 'bi-box-seam', 'can' => 'register assets'],
            ['route' => 'master-files.index', 'active' => 'master-files.*', 'label' => 'Master Files', 'icon' => 'bi-folder2-open', 'can' => 'register assets'],
        ],
        'Transactions' => [
            ['route' => 'asset-modifications.index', 'active' => 'asset-modifications.*', 'label' => 'Asset Modification', 'icon' => 'bi-tools', 'can' => 'modify assets'],
            ['route' => 'asset-revaluations.index', 'active' => 'asset-revaluations.*', 'label' => 'Revaluation', 'icon' => 'bi-arrow-repeat', 'can' => 'modify assets'],
            ['route' => 'asset-sales.index', 'active' => 'asset-sales.*', 'label' => 'Asset Sale', 'icon' => 'bi-cash-coin', 'can' => 'sell assets'],
            ['route' => 'asset-disposals.index', 'active' => 'asset-disposals.*', 'label' => 'Asset Disposal', 'icon' => 'bi-trash3', 'can' => 'dispose assets'],
        ],
        'Reports' => [
            ['route' => 'depreciation.index', 'active' => 'depreciation.*', 'label' => 'Depreciation', 'icon' => 'bi-graph-down-arrow', 'can' => 'register assets'],
            ['route' => 'reports.index', 'active' => 'reports.*', 'label' => 'Reporting', 'icon' => 'bi-bar-chart-line', 'can' => 'register assets'],
        ],
    ];
    $user = auth()->user();
    $sections = array_filter(array_map(
        fn ($links) => array_values(array_filter($links, fn ($link) => $link['can'] === null || ($user && $user->can($link['can'])))),
        $sections
    ));
@endphp
<aside class="am-sidebar" id="am-sidebar" aria-label="Main navigation">
    <div class="am-brand">
        <a href="{{ route('dashboard') }}" class="am-brand-link">
            <span class="am-brand-mark" aria-hidden="true"><i class="bi bi-boxes"></i></span>
            <span class="am-brand-text">
                <span class="am-brand-name">Asset Manager</span>
                <span class="am-brand-tagline">Inventory &amp; Lifecycle</span>
            </span>
        </a>
    </div>

    <nav class="am-menu">
        @foreach ($sections as $heading => $links)
            <div class="am-menu-heading">{{ $heading }}</div>
            @foreach ($links as $link)
                @php
                    $active = request()->routeIs($link['active']);
                @endphp
                <a href="{{ route($link['route']) }}" class="am-menu-link {{ $active ? 'active' : '' }}" title="{{ $link['label'] }}"
                   @if ($active) aria-current="page" @endif>
                    <i class="bi {{ $link['icon'] }}" aria-hidden="true"></i>
                    <span class="am-menu-label">{{ $link['label'] }}</span>
                </a>
            @endforeach
        @endforeach
    </nav>
</aside>
