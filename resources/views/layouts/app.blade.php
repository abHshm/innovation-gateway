<!DOCTYPE html>
@php $rtl = app()->getLocale() === 'ar'; @endphp
<html lang="{{ app()->getLocale() }}" dir="{{ $rtl ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', __('Innovation Gateway')) | {{ __('Innovation Gateway') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;500;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap{{ $rtl ? '.rtl' : '' }}.min.css" rel="stylesheet">
    <style>
        :root { --ink:#10303A; --paper:#F4F6F5; --accent:#C8872B; --line:#D9DFDD; --bs-body-font-family:'IBM Plex Sans Arabic',system-ui,sans-serif; --bs-body-bg:var(--paper); --bs-body-color:#1c2b2f; --bs-link-color:#0e5a66; }
        body { font-family:'IBM Plex Sans Arabic',system-ui,sans-serif; line-height:1.75; }
        .gw-nav { background:var(--ink); }
        .gw-nav .nav-link, .gw-nav .navbar-brand { color:#e8efee; }
        .gw-nav .nav-link:hover, .gw-nav .nav-link.active { color:#fff; box-shadow:inset 0 -2px 0 var(--accent); }
        .gw-brand-mark { display:inline-block; width:.7rem; height:.7rem; background:var(--accent); border-radius:50%; margin-inline-end:.5rem; }
        .btn-accent { background:var(--accent); border-color:var(--accent); color:#1a1205; font-weight:500; }
        .btn-accent:hover { background:#b4761f; border-color:#b4761f; color:#fff; }
        .btn-ink { background:var(--ink); border-color:var(--ink); color:#fff; }
        .btn-ink:hover { background:#0b222a; color:#fff; }
        .panel { background:#fff; border:1px solid var(--line); border-radius:.4rem; }
        .panel-head { padding:.8rem 1.1rem; border-bottom:1px solid var(--line); font-weight:700; }
        .panel-body { padding:1.1rem; }
        .stat { font-size:2.2rem; font-weight:700; line-height:1.1; color:var(--ink); }
        .pipeline { display:flex; flex-wrap:wrap; gap:0; border:1px solid var(--line); background:#fff; border-radius:.4rem; }
        .pipeline > div { flex:1 1 160px; padding:1rem 1.2rem; border-inline-end:1px solid var(--line); }
        .pipeline > div:last-child { border-inline-end:0; }
        .stage-track { display:flex; gap:.35rem; }
        .stage-track span { flex:1; height:.4rem; background:var(--line); border-radius:2px; }
        .stage-track span.on { background:var(--accent); }
        .table > :not(caption) > * > * { padding:.75rem .9rem; }
        a { text-underline-offset:3px; }
        footer { color:#5b6b6e; font-size:.9rem; }
        :focus-visible { outline:3px solid var(--accent); outline-offset:2px; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg gw-nav">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}"><span class="gw-brand-mark"></span>{{ __('Innovation Gateway') }}</a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-label="Menu">
            <span class="navbar-toggler-icon" style="filter:invert(1)"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                @auth
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('ideas.*') ? 'active' : '' }}" href="{{ route('ideas.index') }}">{{ auth()->user()->isStaff() ? __('All ideas') : __('My ideas') }}</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('projects.*') ? 'active' : '' }}" href="{{ route('projects.index') }}">{{ __('Projects') }}</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('events.*') ? 'active' : '' }}" href="{{ route('events.index') }}">{{ __('Events') }}</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('partners.*') ? 'active' : '' }}" href="{{ route('partners.index') }}">{{ __('Partners') }}</a></li>
                    @if(auth()->user()->isAdmin())
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">{{ __('Users') }}</a></li>
                    @endif
                @endauth
            </ul>
            <div class="d-flex align-items-center gap-3">
                <a class="nav-link p-0" style="color:#e8efee" href="{{ route('lang', $rtl ? 'en' : 'ar') }}">{{ $rtl ? 'English' : 'العربية' }}</a>
                @auth
                    <span class="small" style="color:#b9c9c7">{{ auth()->user()->name }} · {{ __('role_'.auth()->user()->role) }}</span>
                    <form method="POST" action="{{ route('logout') }}">@csrf
                        <button class="btn btn-sm btn-outline-light">{{ __('Log out') }}</button>
                    </form>
                @else
                    <a class="btn btn-sm btn-outline-light" href="{{ route('login') }}">{{ __('Log in') }}</a>
                    <a class="btn btn-sm btn-accent" href="{{ route('register') }}">{{ __('Register') }}</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<main class="container py-4">
    @if(session('success'))
        <div class="alert alert-success" role="status">{{ session('success') }}</div>
    @endif
    @if($errors->has('event') || $errors->has('role'))
        <div class="alert alert-danger" role="alert">{{ $errors->first('event') ?: $errors->first('role') }}</div>
    @endif
    @yield('content')
</main>

<footer class="container py-4 border-top">
    {{ __('Innovation and Technology Transfer Center') }} — {{ __('University of Aleppo') }}
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
