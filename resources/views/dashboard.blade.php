<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#a4e1f2">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Aqua Smart — Admin boshqaruv paneli</title>

    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Cpath fill='%230b84c4' d='M32 6C21 21 12 31 12 42a20 20 0 0 0 40 0c0-11-9-21-20-36z'/%3E%3C/svg%3E">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="aqua-body">
    <a class="skip-link" href="#admin-content">Boshqaruv paneliga o'tish</a>

    <!-- ==================== FLOATING PILL ADMIN HEADER ==================== -->
    <header class="site-header">
        <div class="header-inner">
            <a class="site-logo" href="{{ route('dashboard') }}" aria-label="Aqua Smart Admin">
                <svg width="24" height="24" viewBox="0 0 36 36" fill="none" aria-hidden="true">
                    <path d="M18 3C11.5 12 6.5 17.8 6.5 23.6C6.5 29.9 11.65 34.5 18 34.5C24.35 34.5 29.5 29.9 29.5 23.6C29.5 17.8 24.5 12 18 3Z" fill="#0B84C4"/>
                    <path d="M13.6 16.2C11.9 19.3 11.4 22.3 12.4 25.4" stroke="#E0F7FF" stroke-width="2.4" stroke-linecap="round"/>
                </svg>
                <span>Aqua Smart <span class="site-logo-word-accent">Admin</span></span>
            </a>

            <nav class="site-nav" aria-label="Admin navigatsiya">
                <button
                    class="menu-button"
                    type="button"
                    popovertarget="site-menu"
                    popovertargetaction="toggle"
                    aria-controls="site-menu"
                    aria-label="Menyu"
                >
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/>
                    </svg>
                    <span>Menyu</span>
                </button>

                <ul id="site-menu" class="site-menu" popover="auto">
                    <li><a href="#telemetriya">Telemetriya</a></li>
                    <li><a href="#qurilmalar">Qurilmalar</a></li>
                    <li><a href="#murojaatlar">Murojaatlar</a></li>
                    <li><a href="{{ route('home') }}">Sayt ↗</a></li>
                    <li class="menu-mobile-only">
                        <form method="POST" action="{{ route('logout') }}" aria-label="Tizimdan chiqish (mobil)">
                            @csrf
                            <button type="submit" class="btn-danger-ghost" style="inline-size:100%;justify-content:center;padding:0.65rem 1rem;">
                                Tizimdan chiqish
                            </button>
                        </form>
                    </li>
                </ul>
            </nav>

            <div class="header-actions">
                <button
                    type="button"
                    class="btn-nav-dark"
                    command="show-modal"
                    commandfor="add-device-dialog"
                >
                    + Qurilma
                </button>

                <form method="POST" action="{{ route('logout') }}" class="header-desktop-secondary" aria-label="Tizimdan chiqish">
                    @csrf
                    <button type="submit" class="btn-nav-ghost">
                        Chiqish
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main id="admin-content" class="admin-main">
        <div class="aqua-container">
            <!-- Header Title Row -->
            <div style="display:flex;flex-wrap:wrap;align-items:flex-end;justify-content:space-between;gap:1rem;margin-block-end:1.4rem;">
                <div>
                    <div class="section-tag" style="margin-block-end:0.45rem;">Aqua Smart · Boshqaruv markazi</div>
                    <h1 style="margin:0;font-size:clamp(1.6rem,3vw,2.15rem);font-weight:800;color:var(--aqua-navy);letter-spacing:-0.03em;">
                        Admin boshqaruv paneli
                    </h1>
                </div>

                <div style="display:flex;align-items:center;gap:0.65rem;">
                    <span class="badge-pill badge-pill--green">
                        <span class="status-dot status-dot--pulse" aria-hidden="true"></span>
                        {{ auth()->user()->name }}
                    </span>
                    <a href="{{ route('home') }}" class="btn-secondary" style="padding:0.48rem 1rem;font-size:0.84rem;">
                        Saytni ko'rish ↗
                    </a>
                </div>
            </div>

            <!-- Flash Messages -->
            @if (session('admin_status'))
                <div class="admin-flash" role="status" aria-live="polite">
                    <span>✓ {{ session('admin_status') }}</span>
                </div>
            @endif

            @if (session('admin_error'))
                <div class="admin-flash admin-flash--error" role="alert">
                    <span>! {{ session('admin_error') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="admin-flash admin-flash--error" role="alert">
                    <div><strong>Xatolik aniqlandi:</strong> {{ $errors->first() }}</div>
                </div>
            @endif

            <!-- ==================== TOP KPI CARDS ==================== -->
            <section class="admin-kpi-grid" aria-label="Asosiy ko'rsatkichlar">
                <article class="aqua-card admin-kpi-card">
                    <div class="telemetry-label">Faol qurilmalar</div>
                    <div class="admin-kpi-value stat-big--cyan">{{ $stats['online_count'] }} / {{ $stats['device_count'] }}</div>
                    <div class="telemetry-note">Wi-Fi va LCD ulangan stendlar</div>
                </article>

                <article class="aqua-card admin-kpi-card">
                    <div class="telemetry-label">O'rtacha filtr samaradorligi</div>
                    <div class="admin-kpi-value stat-big--green">{{ $stats['avg_efficiency'] }}%</div>
                    <div class="telemetry-note">Tosh, qum va paxta qatlamlari</div>
                </article>

                <article class="aqua-card admin-kpi-card">
                    <div class="telemetry-label">Qayta ishlangan suv</div>
                    <div class="admin-kpi-value stat-big--cyan">{{ number_format($stats['total_liters'], 0, '.', ' ') }} L</div>
                    <div class="telemetry-note">Barcha pilot obyektlar bo'yicha</div>
                </article>

                <article class="aqua-card admin-kpi-card">
                    <div class="telemetry-label">Yangi murojaatlar</div>
                    <div class="admin-kpi-value {{ $stats['leak_alerts'] > 0 ? 'status-tag--danger' : 'stat-big--amber' }}">
                        {{ $stats['new_requests'] }} ta
                    </div>
                    <div class="telemetry-note">
                        @if ($stats['leak_alerts'] > 0)
                            Diqqat: {{ $stats['leak_alerts'] }} ta quvur sizishi faol!
                        @else
                            Jami {{ $stats['total_requests'] }} ta hamkorlik so'rovi
                        @endif
                    </div>
                </article>
            </section>

            <!-- ==================== LIVE DEVICE TELEMETRY CONTROL ==================== -->
            <section id="telemetriya" class="admin-split-grid" aria-label="Qurilma boshqaruvi">
                @if ($activeDevice)
                    <!-- Left: Edit Active Device Telemetry Form -->
                    <div class="aqua-card admin-panel">
                        <div class="admin-panel-head">
                            <div>
                                <div class="section-tag" style="margin-block-end:0.3rem;">Jonli datchik boshqaruvi</div>
                                <h2 id="device-control-heading" style="margin:0;font-size:1.2rem;font-weight:800;color:var(--aqua-navy);">
                                    {{ $activeDevice->code }} — {{ $activeDevice->name }}
                                </h2>
                            </div>

                            <form method="POST" action="{{ route('admin.devices.refresh-filter', $activeDevice) }}" aria-label="Filtr qatlamini yangilash">
                                @csrf
                                <button type="submit" class="btn-secondary" style="padding:0.45rem 0.95rem;font-size:0.78rem;">
                                    Filtrni yangilash (99%)
                                </button>
                            </form>
                        </div>

                        <!-- Device Selector Tabs -->
                        <div class="admin-device-tabs" role="navigation" aria-label="Qurilmani tanlash">
                            @foreach ($devices as $dev)
                                <a
                                    href="{{ route('dashboard', ['device' => $dev->id]) }}"
                                    class="device-tab"
                                    @if ($dev->id === $activeDevice->id) aria-current="page" @endif
                                >
                                    <span class="status-dot {{ $dev->pipe_status === 'leak' ? 'status-dot--danger' : '' }}" aria-hidden="true"></span>
                                    <span>{{ $dev->code }}</span>
                                    @if ($dev->is_primary)
                                        <span>★</span>
                                    @endif
                                </a>
                            @endforeach
                        </div>

                        <form
                            method="POST"
                            action="{{ route('admin.devices.update', $activeDevice) }}"
                            aria-labelledby="device-control-heading"
                        >
                            @csrf
                            @method('PATCH')

                            <div class="admin-form-grid-2">
                                <div class="form-field">
                                    <label class="form-label" for="dev-name">Qurilma nomi <span aria-hidden="true">*</span></label>
                                    <input id="dev-name" name="name" type="text" class="form-input" value="{{ old('name', $activeDevice->name) }}" required>
                                </div>

                                <div class="form-field">
                                    <label class="form-label" for="dev-liters">Qayta ishlangan suv (Litr)</label>
                                    <input id="dev-liters" name="reclaimed_liters" type="number" min="0" max="10000000" class="form-input" value="{{ old('reclaimed_liters', $activeDevice->reclaimed_liters) }}" required>
                                </div>
                            </div>

                            <fieldset class="admin-fieldset">
                                <legend>Rezervuar va filtr ko'rsatkichlari</legend>

                                <div class="form-field">
                                    <div style="display:flex;justify-content:space-between;align-items:center;margin-block-end:0.35rem;">
                                        <label class="form-label" for="dev-water-level" style="margin:0;">Toza suv zaxirasi (%)</label>
                                        <strong id="out-water-level" style="font-family:var(--font-mono);color:var(--aqua-blue-deep);">{{ $activeDevice->water_level }}%</strong>
                                    </div>
                                    <input
                                        id="dev-water-level"
                                        name="water_level"
                                        type="range"
                                        min="0"
                                        max="100"
                                        class="aqua-range"
                                        value="{{ old('water_level', $activeDevice->water_level) }}"
                                        data-range-output="out-water-level"
                                        data-range-suffix="%"
                                    >
                                </div>

                                <div class="form-field" style="margin-block-end:0;">
                                    <div style="display:flex;justify-content:space-between;align-items:center;margin-block-end:0.35rem;">
                                        <label class="form-label" for="dev-filter-eff" style="margin:0;">Filtr samaradorligi (%)</label>
                                        <strong id="out-filter-eff" style="font-family:var(--font-mono);color:var(--aqua-green);">{{ $activeDevice->filter_efficiency }}%</strong>
                                    </div>
                                    <input
                                        id="dev-filter-eff"
                                        name="filter_efficiency"
                                        type="range"
                                        min="0"
                                        max="100"
                                        class="aqua-range"
                                        value="{{ old('filter_efficiency', $activeDevice->filter_efficiency) }}"
                                        data-range-output="out-filter-eff"
                                        data-range-suffix="%"
                                    >
                                </div>
                            </fieldset>

                            <fieldset class="admin-fieldset">
                                <legend>Quvur holati (Namlik sensori)</legend>
                                <div class="admin-radio-row">
                                    <label class="admin-radio-label">
                                        <input type="radio" name="pipe_status" value="stable" @checked(old('pipe_status', $activeDevice->pipe_status) === 'stable')>
                                        <span>Barqaror (normal)</span>
                                    </label>
                                    <label class="admin-radio-label">
                                        <input type="radio" name="pipe_status" value="leak" @checked(old('pipe_status', $activeDevice->pipe_status) === 'leak')>
                                        <span style="color:var(--aqua-danger);">Suv sizishi aniqlandi (avariya)</span>
                                    </label>
                                </div>
                            </fieldset>

                            <fieldset class="admin-fieldset">
                                <legend>Obyekt turi</legend>
                                <div class="admin-radio-row">
                                    <label class="admin-radio-label">
                                        <input type="radio" name="location_type" value="school" @checked(old('location_type', $activeDevice->location_type) === 'school')>
                                        <span>Maktab</span>
                                    </label>
                                    <label class="admin-radio-label">
                                        <input type="radio" name="location_type" value="home" @checked(old('location_type', $activeDevice->location_type) === 'home')>
                                        <span>Xonadon</span>
                                    </label>
                                    <label class="admin-radio-label">
                                        <input type="radio" name="location_type" value="lab" @checked(old('location_type', $activeDevice->location_type) === 'lab')>
                                        <span>Laboratoriya</span>
                                    </label>
                                </div>
                            </fieldset>

                            <fieldset class="admin-fieldset">
                                <legend>Komponentlar holati</legend>
                                <div class="admin-form-grid-2">
                                    <div class="form-field" style="margin-block-end:0;">
                                        <label class="form-label" for="dev-ultra">Ultrasonik datchik</label>
                                        <select id="dev-ultra" name="ultrasonic_status" class="form-input">
                                            <option value="sinovda" @selected($activeDevice->ultrasonic_status === 'sinovda')>Sinovda</option>
                                            <option value="faol" @selected($activeDevice->ultrasonic_status === 'faol')>Faol</option>
                                            <option value="o'chiq" @selected($activeDevice->ultrasonic_status === "o'chiq")>O'chiq</option>
                                        </select>
                                    </div>

                                    <div class="form-field" style="margin-block-end:0;">
                                        <label class="form-label" for="dev-moist">Namlik sensori</label>
                                        <select id="dev-moist" name="moisture_status" class="form-input">
                                            <option value="faol" @selected($activeDevice->moisture_status === 'faol')>Faol</option>
                                            <option value="ogohlantirish" @selected($activeDevice->moisture_status === 'ogohlantirish')>Ogohlantirish</option>
                                            <option value="o'chiq" @selected($activeDevice->moisture_status === "o'chiq")>O'chiq</option>
                                        </select>
                                    </div>

                                    <div class="form-field" style="margin-block-end:0;">
                                        <label class="form-label" for="dev-filter">Tabiiy filtr moduli</label>
                                        <select id="dev-filter" name="filter_module_status" class="form-input">
                                            <option value="tayyor" @selected($activeDevice->filter_module_status === 'tayyor')>Tayyor</option>
                                            <option value="almashtirish_kerak" @selected($activeDevice->filter_module_status === 'almashtirish_kerak')>Almashtirish kerak</option>
                                        </select>
                                    </div>

                                    <div class="form-field" style="margin-block-end:0;">
                                        <label class="form-label" for="dev-wifi">LCD va Wi-Fi</label>
                                        <select id="dev-wifi" name="wifi_status" class="form-input">
                                            <option value="ulangan" @selected($activeDevice->wifi_status === 'ulangan')>Ulangan</option>
                                            <option value="uzilgan" @selected($activeDevice->wifi_status === 'uzilgan')>Uzilgan</option>
                                        </select>
                                    </div>
                                </div>
                            </fieldset>

                            <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:0.85rem;">
                                <label style="display:inline-flex;align-items:center;gap:0.5rem;font-size:0.86rem;font-weight:600;color:var(--text-secondary);cursor:pointer;">
                                    <input type="checkbox" name="is_primary" value="1" @checked($activeDevice->is_primary) style="accent-color:var(--aqua-blue);inline-size:1rem;block-size:1rem;">
                                    <span>Bosh sahifada asosiy qurilma sifatida ko'rsatish</span>
                                </label>

                                <button type="submit" class="btn-primary">
                                    O'zgarishlarni saqlash
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Right: Deep Navy Contrast Live Preview Card (Matching Hero & Mockup Dark Card) -->
                    <div class="aqua-card--navy navy-control-card" aria-label="Tanlangan qurilma jonli ko'rinishi">
                        <div>
                            <div style="display:flex;align-items:center;justify-content:space-between;gap:0.75rem;margin-block-end:1rem;">
                                <span style="font-family:var(--font-mono);font-size:0.76rem;color:#7dd3fc;letter-spacing:0.08em;">
                                    {{ strtoupper($activeDevice->code . ' · ' . $activeDevice->locationLabel()) }}
                                </span>
                                <span style="display:inline-flex;align-items:center;gap:0.4rem;font-size:0.8rem;font-weight:700;color:#34d399;">
                                    <span class="status-dot {{ $activeDevice->wifi_status === 'ulangan' ? 'status-dot--pulse' : 'status-dot--danger' }}" aria-hidden="true"></span>
                                    {{ $activeDevice->wifi_status === 'ulangan' ? 'Onlayn' : 'Oflayn' }}
                                </span>
                            </div>

                            <h2 style="margin:0 0 1.25rem;font-size:1.35rem;font-weight:800;color:#ffffff;">
                                {{ $activeDevice->name }}
                            </h2>

                            <div class="navy-live-strip" style="padding-block-start:0;border-block-start:0;margin-block-end:1rem;">
                                <div class="navy-mini-metric">
                                    <div style="font-size:0.72rem;color:var(--text-on-navy-muted);text-transform:uppercase;">Toza suv zaxirasi</div>
                                    <div style="font-size:2.1rem;font-weight:800;color:#38bdf8;line-height:1.1;">{{ $activeDevice->water_level }}%</div>
                                    <div class="floating-bar-track" style="background:rgba(255,255,255,0.14);">
                                        <div class="floating-bar-fill" style="inline-size: {{ $activeDevice->water_level }}%;"></div>
                                    </div>
                                </div>

                                <div class="navy-mini-metric">
                                    <div style="font-size:0.72rem;color:var(--text-on-navy-muted);text-transform:uppercase;">Filtr samaradorligi</div>
                                    <div style="font-size:2.1rem;font-weight:800;color:#34d399;line-height:1.1;">{{ $activeDevice->filter_efficiency }}%</div>
                                    <div style="font-size:0.75rem;color:var(--text-on-navy-muted);margin-block-start:0.35rem;">
                                        Yangilangan: {{ $activeDevice->last_filter_changed_at ? $activeDevice->last_filter_changed_at->format('d.m.Y') : '—' }}
                                    </div>
                                </div>
                            </div>

                            <div class="pipe-status-bar" data-state="{{ $activeDevice->pipe_status === 'leak' ? 'leak' : 'ok' }}" style="margin-block-end:1rem;">
                                <span class="pipe-status-left">
                                    <span class="status-dot {{ $activeDevice->pipe_status === 'leak' ? 'status-dot--danger' : '' }}" aria-hidden="true"></span>
                                    <span>{{ $activeDevice->pipe_status === 'leak' ? 'DIQQAT: Quvurda suv sizishi aniqlandi!' : 'Quvurlar holati barqaror' }}</span>
                                </span>
                            </div>

                            <div class="navy-mini-metric" style="display:grid;gap:0.55rem;font-size:0.86rem;">
                                <div style="display:flex;justify-content:space-between;">
                                    <span style="color:var(--text-on-navy-muted);">Ultrasonik datchik</span>
                                    <strong style="color:#fbbf24;">{{ ucfirst($activeDevice->ultrasonic_status) }}</strong>
                                </div>
                                <div style="display:flex;justify-content:space-between;">
                                    <span style="color:var(--text-on-navy-muted);">Namlik sensori</span>
                                    <strong style="color:{{ $activeDevice->moisture_status === 'ogohlantirish' ? '#fca5a5' : '#34d399' }};">{{ ucfirst($activeDevice->moisture_status) }}</strong>
                                </div>
                                <div style="display:flex;justify-content:space-between;">
                                    <span style="color:var(--text-on-navy-muted);">Tabiiy filtr moduli</span>
                                    <strong style="color:#38bdf8;">{{ ucfirst(str_replace('_', ' ', $activeDevice->filter_module_status)) }}</strong>
                                </div>
                                <div style="display:flex;justify-content:space-between;">
                                    <span style="color:var(--text-on-navy-muted);">LCD va Wi-Fi</span>
                                    <strong style="color:#38bdf8;">{{ ucfirst($activeDevice->wifi_status) }}</strong>
                                </div>
                            </div>
                        </div>

                        <div style="padding:0.85rem 1rem;border-radius:var(--radius-md);background:rgba(255,255,255,0.08);font-size:0.82rem;color:var(--text-on-navy-muted);">
                            <strong style="color:#ffffff;">Taqdimot maslahati:</strong> Saqlangan barcha qiymatlar asosiy sahifadagi (<code style="color:#7dd3fc;">/</code>) jonli tomchi va smartfon blokida darhol aks etadi.
                        </div>
                    </div>
                @endif
            </section>

            <!-- ==================== ALL PILOT DEVICES TABLE ==================== -->
            <section id="qurilmalar" style="margin-block-end:2rem;">
                <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:0.75rem;margin-block-end:1rem;">
                    <div>
                        <div class="section-tag" style="margin-block-end:0.35rem;">Pilot qurilmalar reestri</div>
                        <h2 id="devices-table-caption" style="margin:0;font-size:1.35rem;font-weight:800;color:var(--aqua-navy);">
                            O'rnatilgan Aqua Smart tizimlari
                        </h2>
                    </div>

                    <button type="button" class="btn-secondary" command="show-modal" commandfor="add-device-dialog">
                        + Qurilma qo'shish
                    </button>
                </div>

                <div class="table-card">
                    <div tabindex="0" role="region" aria-labelledby="devices-table-caption" class="table-wrapper">
                        <table class="aqua-table aqua-table--devices">
                            <thead>
                                <tr>
                                    <th scope="col">Kod va nomi</th>
                                    <th scope="col">Obyekt</th>
                                    <th scope="col">Suv / Filtr</th>
                                    <th scope="col">Holati</th>
                                    <th scope="col">Amal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($devices as $dev)
                                    <tr>
                                        <th scope="row">
                                            <div>
                                                <span style="font-family:var(--font-mono);color:var(--aqua-blue-deep);">{{ $dev->code }}</span>
                                                @if ($dev->is_primary)
                                                    <span class="badge-pill badge-pill--amber" style="margin-inline-start:0.35rem;">asosiy</span>
                                                @endif
                                                <div style="font-weight:500;font-size:0.84rem;color:var(--text-secondary);">{{ $dev->name }}</div>
                                            </div>
                                        </th>
                                        <td>{{ $dev->locationLabel() }}</td>
                                        <td style="font-family:var(--font-mono);font-weight:700;">
                                            <span style="color:var(--aqua-blue-deep);">{{ $dev->water_level }}%</span>
                                            /
                                            <span style="color:var(--aqua-green);">{{ $dev->filter_efficiency }}%</span>
                                        </td>
                                        <td>
                                            @if ($dev->pipe_status === 'leak')
                                                <span class="badge-pill badge-pill--danger">Sizish aniqlandi</span>
                                            @else
                                                <span class="badge-pill badge-pill--green">Barqaror</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="admin-inline-form" style="justify-content:flex-end;">
                                                <a href="{{ route('dashboard', ['device' => $dev->id]) }}#telemetriya" class="btn-micro" style="text-decoration:none;">
                                                    Boshqarish
                                                </a>
                                                @if (!$dev->is_primary)
                                                    <form method="POST" action="{{ route('admin.devices.destroy', $dev) }}" aria-label="{{ $dev->code }} qurilmasini o'chirish">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn-danger-ghost">O'chirish</button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- ==================== PILOT / CONTACT REQUESTS SECTION ==================== -->
            <section id="murojaatlar">
                <div class="section-tag" style="margin-block-end:0.35rem;">Kelgan murojaatlar</div>
                <h2 id="requests-table-caption" style="margin:0 0 1rem;font-size:1.35rem;font-weight:800;color:var(--aqua-navy);">
                    Hamkorlik va sinov so'rovlari ({{ $pilotRequests->count() }})
                </h2>

                <search>
                    <form method="GET" action="{{ route('dashboard') }}#murojaatlar" class="admin-search-bar" aria-label="Murojaatlarni qidirish va filtrlash">
                        <label class="visually-hidden" for="req-search">Ism yoki telefon bo'yicha qidirish</label>
                        <input
                            id="req-search"
                            type="search"
                            name="q"
                            class="form-input"
                            style="max-inline-size:20rem;"
                            placeholder="Ism, telefon yoki izoh..."
                            value="{{ $search }}"
                        >

                        <label class="visually-hidden" for="req-status-filter">Holat bo'yicha filtrlash</label>
                        <select id="req-status-filter" name="status" class="form-input" style="max-inline-size:13rem;">
                            <option value="all" @selected($statusFilter === 'all')>Barcha holatlar</option>
                            <option value="new" @selected($statusFilter === 'new')>Yangi</option>
                            <option value="contacted" @selected($statusFilter === 'contacted')>Bog'lanildi</option>
                            <option value="approved" @selected($statusFilter === 'approved')>Tasdiqlandi</option>
                        </select>

                        <button type="submit" class="btn-primary" style="padding:0.58rem 1.2rem;font-size:0.86rem;">
                            Qidirish
                        </button>

                        @if ($search !== '' || $statusFilter !== 'all')
                            <a href="{{ route('dashboard') }}#murojaatlar" class="btn-secondary" style="padding:0.55rem 1rem;font-size:0.84rem;">
                                Tozalash
                            </a>
                        @endif
                    </form>
                </search>

                <div class="table-card">
                    <div tabindex="0" role="region" aria-labelledby="requests-table-caption" class="table-wrapper">
                        <table class="aqua-table aqua-table--requests">
                            <thead>
                                <tr>
                                    <th scope="col">Ism va izoh</th>
                                    <th scope="col">Aloqa</th>
                                    <th scope="col">Yo'nalish</th>
                                    <th scope="col">Holat</th>
                                    <th scope="col">Boshqaruv</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($pilotRequests as $req)
                                    <tr>
                                        <th scope="row">
                                            <div>{{ $req->name }}</div>
                                            @if ($req->note)
                                                <div style="font-weight:400;font-size:0.8rem;color:var(--text-muted);white-space:normal;max-inline-size:22rem;">
                                                    {{ $req->note }}
                                                </div>
                                            @endif
                                        </th>
                                        <td style="font-family:var(--font-mono);font-size:0.82rem;">{{ $req->phone }}</td>
                                        <td>{{ $req->organizationLabel() }}</td>
                                        <td>
                                            @php
                                                $pillClass = match ($req->status) {
                                                    'approved' => 'badge-pill--green',
                                                    'contacted' => 'badge-pill--cyan',
                                                    default => 'badge-pill--amber',
                                                };
                                            @endphp
                                            <span class="badge-pill {{ $pillClass }}">{{ ucfirst($req->statusLabel()) }}</span>
                                        </td>
                                        <td>
                                            <div class="admin-inline-form" style="justify-content:flex-end;">
                                                <form method="POST" action="{{ route('admin.requests.update', $req) }}" class="admin-inline-form" aria-label="{{ $req->name }} holatini yangilash">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="q" value="{{ $search }}">
                                                    <input type="hidden" name="filter_status" value="{{ $statusFilter }}">
                                                    <label class="visually-hidden" for="status-{{ $req->id }}">{{ $req->name }} holati</label>
                                                    <select id="status-{{ $req->id }}" name="status" class="admin-select-compact">
                                                        <option value="new" @selected($req->status === 'new')>Yangi</option>
                                                        <option value="contacted" @selected($req->status === 'contacted')>Bog'lanildi</option>
                                                        <option value="approved" @selected($req->status === 'approved')>Tasdiqlandi</option>
                                                    </select>
                                                    <button type="submit" class="btn-micro">Saqlash</button>
                                                </form>

                                                <form method="POST" action="{{ route('admin.requests.destroy', $req) }}" aria-label="{{ $req->name }} murojaatini o'chirish">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn-danger-ghost">O'chirish</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" style="text-align:center;padding:2rem;color:var(--text-muted);">
                                            Hozircha bu filtr bo'yicha murojaat topilmadi.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <!-- ==================== ADD NEW DEVICE DIALOG ==================== -->
    <dialog id="add-device-dialog" class="aqua-dialog" closedby="any" aria-labelledby="add-device-title">
        <div class="dialog-header">
            <h1 id="add-device-title" class="dialog-title">Yangi Aqua Smart qurilmasi</h1>
            <button type="button" class="dialog-close" command="close" commandfor="add-device-dialog" aria-label="Oynani yopish">
                ✕
            </button>
        </div>

        <div class="dialog-body">
            <form method="POST" action="{{ route('admin.devices.store') }}" aria-labelledby="add-device-title">
                @csrf

                <div class="form-field">
                    <label class="form-label" for="new-dev-code">Qurilma kodi <span aria-hidden="true">*</span></label>
                    <span id="code-hint" class="field-hint">Masalan: AQ-004</span>
                    <input
                        id="new-dev-code"
                        name="code"
                        type="text"
                        class="form-input"
                        placeholder="AQ-004"
                        autocorrect="off"
                        autocapitalize="characters"
                        spellcheck="false"
                        aria-describedby="code-hint"
                        required
                        autofocus
                    >
                </div>

                <div class="form-field">
                    <label class="form-label" for="new-dev-name">Obyekt / Qurilma nomi <span aria-hidden="true">*</span></label>
                    <input id="new-dev-name" name="name" type="text" class="form-input" placeholder="Masalan: 45-maktab hovli rezervuari" required>
                </div>

                <fieldset class="admin-fieldset">
                    <legend>Obyekt turi</legend>
                    <div class="admin-radio-row">
                        <label class="admin-radio-label">
                            <input type="radio" name="location_type" value="school" checked>
                            <span>Maktab</span>
                        </label>
                        <label class="admin-radio-label">
                            <input type="radio" name="location_type" value="home">
                            <span>Xonadon</span>
                        </label>
                        <label class="admin-radio-label">
                            <input type="radio" name="location_type" value="lab">
                            <span>Laboratoriya</span>
                        </label>
                    </div>
                </fieldset>

                <div class="admin-form-grid-2">
                    <div class="form-field">
                        <label class="form-label" for="new-dev-level">Suv zaxirasi (%)</label>
                        <input id="new-dev-level" name="water_level" type="number" min="0" max="100" value="80" class="form-input" required>
                    </div>

                    <div class="form-field">
                        <label class="form-label" for="new-dev-eff">Filtr samaradorligi (%)</label>
                        <input id="new-dev-eff" name="filter_efficiency" type="number" min="0" max="100" value="95" class="form-input" required>
                    </div>
                </div>

                <div class="form-field">
                    <label class="form-label" for="new-dev-liters">Boshlang'ich qayta ishlangan suv (Litr)</label>
                    <input id="new-dev-liters" name="reclaimed_liters" type="number" min="0" value="1200" class="form-input">
                </div>

                <div style="display:flex;justify-content:flex-end;gap:0.65rem;">
                    <button type="button" class="btn-secondary" command="close" commandfor="add-device-dialog">Bekor qilish</button>
                    <button type="submit" class="btn-primary">Qurilmani qo'shish</button>
                </div>
            </form>
        </div>
    </dialog>
</body>
</html>
