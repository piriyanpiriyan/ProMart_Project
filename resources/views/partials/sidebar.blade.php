@php
    $role = auth()->user()->role;

    $menus = [
        'admin' => [
            ['Dashboard', 'dashboard', 'speedometer2'],
            ['Companies', 'admin.companies.index', 'building'],
            ['Listings', 'admin.listings.index', 'wrench-adjustable'],
            ['Users', 'admin.users.index', 'people'],
            ['Inquiries', 'admin.inquiries.index', 'chat-left-text'],
        ],
        'company' => [
            ['Dashboard', 'dashboard', 'speedometer2'],
            ['My Profile', 'company.profile.edit', 'card-text'],
            ['Service Listings', 'company.listings.index', 'wrench-adjustable'],
            ['Projects', 'company.projects.index', 'briefcase'],
            ['Inquiries', 'company.inquiries.index', 'envelope'],
        ],
        'customer' => [
            ['Dashboard', 'dashboard', 'speedometer2'],
            ['Find Companies', 'marketplace.search', 'search'],
            ['Home', 'home', 'house'],
        ],
    ];

    $items = $menus[$role] ?? $menus['customer'];
@endphp

<div class="sidebar p-3 d-none d-md-block" style="width: 240px; flex-shrink: 0;">
    <div class="mb-3 px-2">
        <div class="fw-bold text-uppercase small text-muted">{{ ucfirst($role) }} Menu</div>
        <div class="small fw-semibold">{{ auth()->user()->name }}</div>
    </div>
    <nav class="nav flex-column gap-1">
        @foreach ($items as $item)
            @if (Route::has($item[1]))
                <a class="nav-link {{ request()->routeIs($item[1] . '*') ? 'active' : '' }}"
                   href="{{ route($item[1]) }}">
                    <i class="bi bi-{{ $item[2] }} me-2"></i>{{ $item[0] }}
                </a>
            @endif
        @endforeach
    </nav>
</div>