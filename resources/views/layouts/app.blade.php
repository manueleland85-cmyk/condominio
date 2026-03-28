<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Condomio') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,500,1,0" rel="stylesheet" />
    <style>
        :root {
            --md-sys-color-primary: #0f5ea8;
            --md-sys-color-on-primary: #ffffff;
            --md-sys-color-primary-container: #d8ebfb;
            --md-sys-color-on-primary-container: #0a3f70;
            --md-sys-color-secondary: #5ea23a;
            --md-sys-color-surface: #f6f9fc;
            --md-sys-color-surface-container: #eef4f9;
            --md-sys-color-surface-container-high: #e8f0f7;
            --md-sys-color-surface-container-highest: #ddeaf4;
            --md-sys-color-surface-variant: #d7e4f0;
            --md-sys-color-on-surface: #16324f;
            --md-sys-color-on-surface-variant: #486784;
            --md-sys-color-outline: #90aac0;
            --md-sys-color-outline-variant: #c6d9ea;
            --md-sys-color-error: #b3261e;
            --md-sys-color-on-error: #ffffff;
            --md-radius: 16px;
            --md-shadow: 0 1px 2px rgba(0,0,0,.12), 0 1px 3px 1px rgba(0,0,0,.08);
        }

        * { box-sizing: border-box; }
        html { scrollbar-gutter: stable; }
        body { overflow-x: hidden; }
        body {
            margin: 0;
            font-family: Roboto, system-ui, sans-serif;
            background: var(--md-sys-color-surface);
            color: var(--md-sys-color-on-surface);
        }
        a { color: inherit; text-decoration: none; }

        .material-symbols-rounded {
            font-variation-settings: 'FILL' 1, 'wght' 500, 'GRAD' 0, 'opsz' 24;
            font-size: 22px;
            line-height: 1;
        }

        .top-app-bar {
            position: sticky;
            top: 0;
            z-index: 50;
            background: var(--md-sys-color-surface);
            border-bottom: 1px solid var(--md-sys-color-outline-variant);
        }
        .top-app-bar-inner {
            max-width: 640px;
            margin: 0 auto;
            min-height: 64px;
            padding: 8px 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: relative;
        }
        .top-app-side {
            min-width: 40px;
            display: flex;
            align-items: center;
            z-index: 2;
        }
        .top-app-center {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            pointer-events: none;
        }
        .brand {
            width: 170px;
            height: 38px;
            object-fit: contain;
            max-width: 62vw;
        }

        .icon-btn {
            width: 40px;
            height: 40px;
            border-radius: 20px;
            border: 0;
            background: transparent;
            color: var(--md-sys-color-on-surface-variant);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }
        .icon-btn:hover { background: var(--md-sys-color-surface-container); }

        .container {
            max-width: 640px;
            margin: 0 auto;
            padding: 12px 12px 92px;
        }
        .container.no-bottom-nav {
            padding-bottom: 16px;
        }

        .card {
            background: var(--md-sys-color-surface-container);
            border-radius: var(--md-radius);
            box-shadow: var(--md-shadow);
            padding: 16px;
        }

        .input, .select, .textarea {
            width: 100%;
            background: var(--md-sys-color-surface-container-high);
            border: 1px solid var(--md-sys-color-outline-variant);
            border-radius: 12px;
            padding: 12px 14px;
            font: inherit;
            color: var(--md-sys-color-on-surface);
        }
        .input:focus, .select:focus, .textarea:focus {
            outline: 2px solid var(--md-sys-color-primary);
            border-color: #0f5ea8;
        }
        .textarea { min-height: 110px; resize: vertical; }

        .btn {
            border: 0;
            border-radius: 999px;
            padding: 10px 18px;
            font: inherit;
            font-weight: 500;
            cursor: pointer;
        }
        .btn-primary {
            background: var(--md-sys-color-primary);
            color: var(--md-sys-color-on-primary);
        }
        .btn-soft {
            background: #dff1df;
            color: #2f6f2d;
        }
        .btn-muted {
            background: var(--md-sys-color-surface-container-highest);
            color: var(--md-sys-color-on-surface-variant);
        }

        .row { display: flex; gap: 10px; }
        .row.wrap { flex-wrap: wrap; }
        .col { flex: 1; min-width: 0; }
        .stack > * + * { margin-top: 10px; }

        .muted { color: var(--md-sys-color-on-surface-variant); font-size: .86rem; }
        .badge {
            display: inline-flex;
            align-items: center;
            border-radius: 999px;
            padding: 4px 10px;
            font-size: .72rem;
            font-weight: 500;
            background: linear-gradient(180deg, #d8ebfb 0%, #cfe7fb 100%);
            color: var(--md-sys-color-on-primary-container);
        }

        .flash {
            border-radius: 12px;
            padding: 10px 12px;
            margin-bottom: 10px;
            font-size: .86rem;
            font-weight: 500;
            background: #f8d7da;
            color: #842029;
        }
        .flash.ok {
            background: #e3f5df;
            color: #2f6f2d;
        }

        .bottom-nav {
            position: fixed;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 60;
            background: var(--md-sys-color-surface-container);
            border-top: 1px solid var(--md-sys-color-outline-variant);
        }
        .bottom-nav-inner {
            max-width: 640px;
            margin: 0 auto;
            padding: 8px 10px calc(8px + env(safe-area-inset-bottom));
            display: grid;
            gap: 6px;
        }
        .nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            min-height: 52px;
            color: var(--md-sys-color-on-surface-variant);
            font-size: .68rem;
            font-weight: 500;
            letter-spacing: .02em;
        }
        .nav-item.active {
            color: #0f5ea8;
            background: linear-gradient(180deg, #d8ebfb 0%, #cfe7fb 100%);
        }

        @media (max-width: 480px) {
            .brand { max-width: 56vw; }
            .container { padding: 10px 10px 92px; }
            .container.no-bottom-nav { padding-bottom: 12px; }
        }
    </style>
    <meta name="turbo-cache-control" content="no-cache">
    <meta name="turbo-refresh-method" content="morph">
    <meta name="turbo-refresh-scroll" content="preserve">
    <script src="{{ asset('js/turbo.es2017-umd.js') }}" defer></script>
    <style>
        .turbo-progress-bar {
            height: 3px;
            background: linear-gradient(90deg, #0f5ea8 0%, #63b327 100%);
        }
    </style>
    @stack('styles')
</head>
<body>
<header class="top-app-bar">
    <div class="top-app-bar-inner">
        <div class="top-app-side">
            @isset($backUrl)
                <a href="{{ $backUrl }}" class="icon-btn" aria-label="Indietro" title="Indietro">
                    <span class="material-symbols-rounded">arrow_back</span>
                </a>
            @else
                @if(request()->routeIs('dashboard'))
                    <a href="{{ route('profile') }}" class="icon-btn" aria-label="Profilo" title="Profilo">
                        <span class="material-symbols-rounded">account_circle</span>
                    </a>
                @endif
            @endisset
        </div>

        <div class="top-app-center">
            <img src="{{ asset('logo.png') }}" alt="Logo" class="brand">
        </div>

        <div class="top-app-side" style="justify-content:flex-end;">
            <form method="post" action="{{ route('logout') }}" data-turbo="false">
                @csrf
                <button class="icon-btn" type="submit" aria-label="Esci" title="Esci">
                    <span class="material-symbols-rounded">logout</span>
                </button>
            </form>
        </div>
    </div>
</header>

<main class="container {{ !empty($hideBottomNav) ? 'no-bottom-nav' : '' }}">
    @if(session('status'))
        <div class="flash ok">{{ session('status') }}</div>
    @endif
    @if($errors->any())
        <div class="flash">{{ $errors->first() }}</div>
    @endif

    @yield('content')
</main>

@php
    $canManageUsers = auth()->check() && (auth()->user()->isSuperAdmin() || auth()->user()->isElectrician());
    $navItems = [
        ['route' => 'dashboard', 'label' => 'Home', 'match' => 'dashboard', 'icon' => 'home'],
    ];

    if ($canManageUsers) {
        $navItems[] = ['route' => 'users.index', 'label' => 'Utenti', 'match' => 'users.*', 'icon' => 'group'];
    }

    $navItems[] = ['route' => 'condos.index', 'label' => 'Condomini', 'match' => 'condos.*', 'icon' => 'apartment'];
    $navItems[] = ['route' => 'interventions.index', 'label' => 'Lavori', 'match' => 'interventions.*', 'icon' => 'construction'];
@endphp

@if(empty($hideBottomNav))
<nav class="bottom-nav">
    <div class="bottom-nav-inner" style="grid-template-columns: repeat({{ count($navItems) }}, 1fr);">
        @foreach($navItems as $item)
            <a class="nav-item {{ request()->routeIs($item['match']) ? 'active' : '' }}" href="{{ route($item['route']) }}">
                <span class="material-symbols-rounded">{{ $item['icon'] }}</span>
                <span>{{ $item['label'] }}</span>
            </a>
        @endforeach
    </div>
</nav>
@endif

@stack('scripts')
</body>
</html>






