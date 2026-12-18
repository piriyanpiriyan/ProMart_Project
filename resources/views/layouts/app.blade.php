<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ProMart.lk') - Construction & Engineering Marketplace</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root { --promart-primary: #0d6efd; --promart-dark: #0a1f44; }
        body { font-family: 'Segoe UI', system-ui, -apple-system, sans-serif; background-color: #f8fafc; }
        .navbar-promart { background: linear-gradient(90deg, #0a1f44 0%, #123b8f 100%); }
        .navbar-promart .navbar-brand, .navbar-promart .nav-link { color: #fff; }
        .navbar-promart .nav-link:hover { color: #ffc107; }
        .hero { background: linear-gradient(135deg, #0a1f44 0%, #1d4ed8 100%); color: #fff; padding: 4rem 0; }
        .hero .display-4 { font-weight: 700; }
        .card { border: none; box-shadow: 0 2px 10px rgba(0,0,0,.06); transition: transform .15s; }
        .card:hover { transform: translateY(-3px); }
        .badge-verified { background: #e6f4ea; color: #1e7e34; }
        .section-title { font-weight: 700; color: #0a1f44; }
        .footer-promart { background: #0a1f44; color: #cbd5e1; }
        .stat-card .stat-icon { font-size: 2.2rem; }
        .search-box { max-width: 700px; }
        .list-group-item-action { border-left: 4px solid transparent; }
        .list-group-item-action:hover { border-left-color: #0d6efd; }
        .sidebar { min-height: calc(100vh - 76px); background: #fff; border-right: 1px solid #e5e7eb; }
        .sidebar .nav-link { color: #334155; font-weight: 500; }
        .sidebar .nav-link.active { background: #e7f0ff; color: #0d6efd; border-radius: .375rem; }
        .page-header { background: #fff; border-bottom: 1px solid #e5e7eb; }
        .table th { color: #64748b; font-size: .8rem; text-transform: uppercase; letter-spacing: .03em; }
        .company-logo { width: 48px; height: 48px; object-fit: cover; border-radius: .5rem; }
        .company-logo-lg { width: 96px; height: 96px; object-fit: cover; border-radius: .75rem; }
        .alert-flash { position: fixed; top: 84px; right: 20px; z-index: 1050; min-width: 300px; }
        .price-tag { font-size: 1.1rem; font-weight: 600; color: #0d6efd; }
    </style>
    @stack('styles')
</head>
<body>
    @if (session('success') || session('error'))
        <div class="alert-flash">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow" role="alert">
                    <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show shadow" role="alert">
                    <i class="bi bi-exclamation-triangle me-1"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
        </div>
    @endif

    <nav class="navbar navbar-expand-lg navbar-dark navbar-promart sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">
                <i class="bi bi-hammer me-1"></i>ProMart<span class="text-warning">.lk</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('marketplace.search') }}">Find Companies</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('companies.ranking') }}">Top Companies</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('companies.success') }}">Success Rates</a></li>
                </ul>
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    @auth
                        @php
                            $unreadNotificationsList = auth()->user()->unreadNotifications()->latest()->take(5)->get();
                            $unreadNotificationsCount = auth()->user()->unreadNotifications()->count();
                        @endphp
                        <li class="nav-item dropdown">
                            <a class="nav-link position-relative" href="#" id="notificationBell" role="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Notifications">
                                <i class="bi bi-bell-fill"></i>
                                @if ($unreadNotificationsCount > 0)
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning text-dark" style="font-size: .65rem;">
                                        {{ $unreadNotificationsCount > 99 ? '99+' : $unreadNotificationsCount }}
                                    </span>
                                @endif
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="notificationBell" style="min-width: 320px; max-width: 380px;">
                                <li class="dropdown-header d-flex justify-content-between align-items-center">
                                    <span class="fw-semibold text-dark">Notifications</span>
                                    @if ($unreadNotificationsCount > 0)
                                        <form method="POST" action="{{ route('notifications.readAll') }}">
                                            @csrf
                                            <button type="submit" class="btn btn-link btn-sm p-0 align-baseline">Mark all read</button>
                                        </form>
                                    @endif
                                </li>
                                @forelse ($unreadNotificationsList as $notification)
                                    <li>
                                        <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                                            @csrf
                                            <button type="submit" class="dropdown-item text-wrap py-2">
                                                <span class="d-block fw-semibold small">{{ $notification->data['title'] ?? 'Notification' }}</span>
                                                <span class="d-block small text-muted">{{ $notification->data['message'] ?? '' }}</span>
                                                <span class="d-block text-muted" style="font-size: .7rem;">{{ $notification->created_at->diffForHumans() }}</span>
                                            </button>
                                        </form>
                                    </li>
                                @empty
                                    <li><span class="dropdown-item-text small text-muted">No unread notifications.</span></li>
                                @endforelse
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item text-center small fw-semibold" href="{{ route('notifications.index') }}">
                                        View all notifications
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('dashboard') }}">
                                <i class="bi bi-speedometer2 me-1"></i>Dashboard
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle me-1"></i>{{ auth()->user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><span class="dropdown-item-text small text-muted">{{ ucfirst(auth()->user()->role) }}</span></li>
                                @if (auth()->user()->isCompany() && auth()->user()->company)
                                    <li><a class="dropdown-item" href="{{ route('marketplace.company', auth()->user()->company->slug) }}">View Public Profile</a></li>
                                @endif
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                        <li class="nav-item"><a class="btn btn-warning btn-sm ms-2 text-dark fw-semibold" href="{{ route('register') }}">Register</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    @yield('content')

    <footer class="footer-promart py-4 mt-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="fw-bold fs-5 text-white"><i class="bi bi-hammer me-1"></i>ProMart<span class="text-warning">.lk</span></div>
                    <div class="small mt-1">A construction & engineering service marketplace for Sri Lanka.</div>
                </div>
                <div class="col-md-6 text-md-end">
                    <div class="small"><a href="{{ route('privacy') }}" class="link-light text-decoration-underline">Privacy Notice</a></div>
                    <div class="small mt-1">© {{ date('Y') }} ProMart.lk · Built with Laravel</div>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        setTimeout(() => { document.querySelectorAll('.alert-flash .alert').forEach(a => { a.classList.remove('show'); a.remove(); }); }, 5000);
    </script>
    @stack('scripts')
</body>
</html>
