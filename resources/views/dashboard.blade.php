@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
@php
    use Illuminate\Support\Str;
    use Illuminate\Support\Facades\Route;

    /* ------------------------------------------------------------
     | Helper: link hanya dibuat jika route-nya ada.
     | Sesuaikan nama route di $quick jika berbeda di project Anda.
     ------------------------------------------------------------ */
    $link = fn ($name, $params = []) => Route::has($name) ? route($name, $params) : null;

    $total     = max((int) $total_satellites, 1);
    $activePct = (int) round(($active_satellites / $total) * 100);
    $inactPct  = 100 - $activePct;
    $allActive = $inactive_satellites == 0 && $total_satellites > 0;
    $perSat    = round($total_ground_stations / $total, 1);

    /* ---- Orbit ---- */
    $palette  = ['LEO' => '#38bdf8', 'MEO' => '#a78bfa', 'GEO' => '#fbbf24'];
    $fallback = ['#2dd4bf', '#fb7185', '#94a3b8'];
    $fi = 0;
    $orbitRows = collect($satellites_by_orbit)->map(fn ($o) => [
        'label' => (string) data_get($o, 'orbit_type'),
        'count' => (int) data_get($o, 'count'),
    ])->values();
    $orbitSum  = max($orbitRows->sum('count'), 1);
    $orbitRows = $orbitRows->map(function ($r) use ($palette, $fallback, &$fi, $orbitSum) {
        $r['color'] = $palette[strtoupper($r['label'])] ?? $fallback[$fi++ % count($fallback)];
        $r['pct']   = (int) round($r['count'] / $orbitSum * 100);
        return $r;
    });

    /* ---- Country ---- */
    $countryRows = collect($satellites_by_country)->map(fn ($c) => [
        'label' => (string) data_get($c, 'country'),
        'count' => (int) data_get($c, 'count'),
    ])->values();

    $topOrbit   = $orbitRows->sortByDesc('count')->first();
    $topCountry = $countryRows->sortByDesc('count')->first();

    $orbitClass = fn ($t) => match (strtoupper((string) $t)) {
        'LEO' => 'orb-leo', 'MEO' => 'orb-meo', 'GEO' => 'orb-geo', default => 'orb-other',
    };

    /* ---- Quick access (hanya tampil jika route ada) ---- */
    $quick = collect([
        ['Global Tracking',  'fa-globe-americas',  $link('tracking.index'),        'Live map of every satellite',   'LIVE'],
        ['Pass Prediction',  'fa-calendar-alt',    $link('pass-prediction.index'), 'AOS / LOS schedule planner',    'AOS/LOS'],
        ['Satellites',       'fa-satellite',       $link('satellites.index'),      'Manage TLE and satellite data', null],
        ['Ground Stations',  'fa-broadcast-tower', $link('ground-stations.index'), 'Observer locations',            null],
        ['Statistics',       'fa-chart-bar',       $link('statistics.index'),      'Reports and fleet analytics',   null],
    ])->filter(fn ($q) => $q[2]);
@endphp

<style>
    /* ============ Tema: senada dengan sidebar ============ */
    :root {
        --d-bg: #091224;
        --d-bg2: #0c1830;
        --d-card: #101f3c;
        --d-card2: #14264a;
        --d-line: rgba(255, 255, 255, .08);
        --d-ink: #eaf1ff;
        --d-muted: #8fa3c4;
        --d-blue: #2f86ff;
        --d-cyan: #38bdf8;
        --d-teal: #2dd4bf;
        --d-amber: #fbbf24;
        --d-coral: #fb7185;
        --d-violet: #a78bfa;
        --d-radius: 14px;
    }
    .content-wrapper { background: var(--d-bg) !important; }
    .content-header h1, .content-header .m-0 { color: var(--d-ink) !important; }
    .content-header .breadcrumb { background: transparent; }
    .content-header .breadcrumb-item, .content-header .breadcrumb-item a,
    .content-header .breadcrumb-item.active { color: var(--d-muted) !important; }
    .main-header.navbar { background: var(--d-bg2) !important; border-bottom: 1px solid var(--d-line) !important; }
    .main-header .nav-link, .main-header .navbar-nav .nav-link { color: var(--d-muted) !important; }
    .main-header .nav-link:hover { color: var(--d-ink) !important; }
    .main-footer { background: var(--d-bg2) !important; border-top: 1px solid var(--d-line) !important; color: var(--d-muted) !important; }

    .dash { color: var(--d-ink); }
    .dash a { text-decoration: none; }
    .dash .d-card {
        background: var(--d-card); border: 1px solid var(--d-line);
        border-radius: var(--d-radius); height: 100%;
    }
    .dash .d-head {
        display: flex; align-items: center; justify-content: space-between;
        padding: 16px 20px; border-bottom: 1px solid var(--d-line);
    }
    .dash .d-title { margin: 0; font-size: 1rem; font-weight: 600; color: var(--d-ink); }
    .dash .d-title i { color: var(--d-cyan); margin-right: 8px; }
    .dash .d-sub { font-size: .8rem; color: var(--d-muted); }
    .dash .d-body { padding: 20px; }
    .dash .btn-ghost {
        padding: 5px 13px; border-radius: 8px; font-size: .8rem; color: var(--d-cyan);
        border: 1px solid rgba(56, 189, 248, .35); transition: background .15s;
    }
    .dash .btn-ghost:hover { background: rgba(56, 189, 248, .12); color: var(--d-cyan); }

    /* ============ Fleet status ============ */
    .fleet {
        position: relative; display: grid; grid-template-columns: 1.6fr 1fr; overflow: hidden;
        background: linear-gradient(135deg, #0d1f42 0%, #0a1730 60%, #0b1c3a 100%);
        border: 1px solid var(--d-line); border-radius: var(--d-radius); margin-bottom: 20px;
    }
    .fleet-orbit {
        position: absolute; right: -60px; top: 50%; width: 420px; height: 420px;
        margin-top: -210px; pointer-events: none; opacity: .9;
    }
    .fleet-orbit .ring { fill: none; stroke: rgba(56, 189, 248, .14); stroke-width: 1; }
    .fleet-orbit .spin { transform-origin: 210px 210px; animation: spin 26s linear infinite; }
    .fleet-orbit .spin.rev { animation-duration: 40s; animation-direction: reverse; }
    @keyframes spin { to { transform: rotate(360deg); } }
    .fleet-main, .fleet-side { position: relative; z-index: 1; }
    .fleet-main { padding: 26px 28px; }
    .fleet-state { display: flex; align-items: center; gap: 10px; font-size: .88rem; color: var(--d-muted); }
    .fleet-dot { width: 10px; height: 10px; border-radius: 50%; background: var(--d-teal); animation: pulse 2s infinite; }
    .fleet-dot.warn { background: var(--d-amber); }
    @keyframes pulse {
        0%   { box-shadow: 0 0 0 0 rgba(45, 212, 191, .55); }
        70%  { box-shadow: 0 0 0 10px rgba(45, 212, 191, 0); }
        100% { box-shadow: 0 0 0 0 rgba(45, 212, 191, 0); }
    }
    .fleet-headline { font-size: 1.8rem; font-weight: 700; line-height: 1.25; margin: 10px 0 20px; }
    .fleet-headline small { display: block; font-size: .95rem; font-weight: 400; color: var(--d-muted); margin-top: 4px; }
    .fleet-bar { height: 10px; border-radius: 999px; background: rgba(255, 255, 255, .08); overflow: hidden; }
    .fleet-bar > span {
        display: block; height: 100%; border-radius: 999px; width: 0;
        background: linear-gradient(90deg, #2dd4bf, #38bdf8); transition: width 1s ease;
        box-shadow: 0 0 14px rgba(56, 189, 248, .5);
    }
    .fleet-bar-meta { display: flex; justify-content: space-between; margin-top: 8px; font-size: .8rem; color: var(--d-muted); }
    .fleet-side { padding: 26px 28px; display: flex; flex-direction: column; justify-content: center; border-left: 1px solid var(--d-line); }
    .fleet-clock { font-size: 2.3rem; font-weight: 700; letter-spacing: .02em; font-variant-numeric: tabular-nums; }
    .fleet-date { color: var(--d-muted); font-size: .9rem; margin-bottom: 18px; }
    .fleet-actions { display: flex; flex-wrap: wrap; gap: 8px; }
    .fleet-actions a {
        padding: 8px 14px; border-radius: 9px; font-size: .84rem; font-weight: 500;
        color: var(--d-ink); background: rgba(255, 255, 255, .08); transition: background .15s;
    }
    .fleet-actions a:hover { background: rgba(255, 255, 255, .16); color: #fff; }
    .fleet-actions a.primary { background: var(--d-blue); box-shadow: 0 4px 14px rgba(47, 134, 255, .35); }
    .fleet-actions a.primary:hover { background: #4b99ff; }

    /* ============ Stat cards ============ */
    .stat { padding: 18px 20px; position: relative; overflow: hidden; }
    .stat::before {
        content: ""; position: absolute; left: 0; top: 0; bottom: 0; width: 3px; background: var(--sc);
        box-shadow: 0 0 16px var(--sc);
    }
    .stat-top { display: flex; justify-content: space-between; align-items: flex-start; }
    .stat-label { font-size: .85rem; color: var(--d-muted); }
    .stat-value { font-size: 2.3rem; font-weight: 700; line-height: 1.1; margin-top: 6px; font-variant-numeric: tabular-nums; }
    .stat-icon {
        width: 42px; height: 42px; border-radius: 12px; display: grid; place-items: center; font-size: 1.05rem;
        color: var(--sc); background: color-mix(in srgb, var(--sc) 15%, transparent);
    }
    .stat-foot {
        display: flex; justify-content: space-between; align-items: center; margin-top: 14px; padding-top: 12px;
        border-top: 1px solid var(--d-line); font-size: .8rem; color: var(--d-muted); transition: color .15s;
    }
    .stat-foot:hover { color: var(--sc); }

    /* ============ Charts & lists ============ */
    .chart-wrap { position: relative; height: 250px; }
    .legend-list { list-style: none; margin: 18px 0 0; padding: 0; }
    .legend-list li { display: grid; grid-template-columns: 12px 1fr auto auto; gap: 10px; align-items: center; padding: 8px 0; font-size: .88rem; border-top: 1px solid var(--d-line); }
    .legend-list .sw { width: 10px; height: 10px; border-radius: 3px; }
    .legend-list .cnt { font-weight: 600; }
    .legend-list .pct { color: var(--d-muted); width: 42px; text-align: right; }

    .split { display: flex; height: 14px; border-radius: 999px; overflow: hidden; background: rgba(255, 255, 255, .08); }
    .split span { display: block; height: 100%; }
    .split .a { background: linear-gradient(90deg, #2dd4bf, #38bdf8); }
    .split .i { background: var(--d-amber); }
    .split-legend { display: flex; justify-content: space-between; margin-top: 12px; font-size: .85rem; }
    .split-legend .dot { display: inline-block; width: 8px; height: 8px; border-radius: 50%; margin-right: 6px; }

    .insight { display: flex; gap: 12px; padding: 12px 0; border-top: 1px solid var(--d-line); }
    .insight:first-of-type { border-top: 0; padding-top: 0; }
    .insight i { width: 34px; height: 34px; flex: none; display: grid; place-items: center; border-radius: 10px; background: rgba(56, 189, 248, .12); color: var(--d-cyan); }
    .insight b { display: block; font-size: .95rem; }
    .insight span { font-size: .8rem; color: var(--d-muted); }

    /* ============ Quick access ============ */
    .quick { display: grid; grid-template-columns: repeat(auto-fill, minmax(190px, 1fr)); gap: 12px; }
    .quick a {
        display: flex; gap: 12px; align-items: center; padding: 14px; border-radius: 12px;
        background: var(--d-card2); border: 1px solid var(--d-line); color: var(--d-ink); transition: border-color .15s, background .15s;
    }
    .quick a:hover { border-color: rgba(56, 189, 248, .5); background: #18305c; color: #fff; }
    .quick i.ic { width: 38px; height: 38px; border-radius: 10px; display: grid; place-items: center; background: rgba(47, 134, 255, .18); color: var(--d-cyan); flex: none; }
    .quick b { display: block; font-size: .9rem; }
    .quick small { color: var(--d-muted); font-size: .76rem; line-height: 1.3; display: block; }
    .tag { margin-left: 6px; font-size: .62rem; font-weight: 700; padding: 1px 7px; border-radius: 999px; background: rgba(251, 113, 133, .16); color: var(--d-coral); vertical-align: middle; }

    /* ============ Table ============ */
    .sat-table { width: 100%; margin: 0; border-collapse: collapse; color: var(--d-ink); }
    .sat-table th { padding: 12px 20px; font-size: .78rem; font-weight: 600; color: var(--d-muted); background: rgba(255, 255, 255, .03); border-bottom: 1px solid var(--d-line); text-align: left; white-space: nowrap; }
    .sat-table td { padding: 14px 20px; border-bottom: 1px solid var(--d-line); vertical-align: middle; }
    .sat-table tr:last-child td { border-bottom: 0; }
    .sat-table tbody tr:hover { background: rgba(255, 255, 255, .03); }
    .sat-name { display: flex; align-items: center; gap: 12px; font-weight: 600; }
    .sat-name small { display: block; font-weight: 400; color: var(--d-muted); font-size: .75rem; }
    .sat-avatar { width: 36px; height: 36px; border-radius: 10px; display: grid; place-items: center; background: rgba(56, 189, 248, .14); color: var(--d-cyan); font-size: .78rem; font-weight: 700; flex: none; }
    .pill { display: inline-block; padding: 3px 11px; border-radius: 999px; font-size: .75rem; font-weight: 600; }
    .orb-leo   { background: rgba(56, 189, 248, .15); color: #7dd3fc; }
    .orb-meo   { background: rgba(167, 139, 250, .16); color: #c4b5fd; }
    .orb-geo   { background: rgba(251, 191, 36, .16); color: #fcd34d; }
    .orb-other { background: rgba(148, 163, 184, .16); color: #cbd5e1; }
    .st-dot::before { content: ""; display: inline-block; width: 6px; height: 6px; border-radius: 50%; background: currentColor; margin-right: 6px; }
    .st-active   { background: rgba(45, 212, 191, .15); color: #5eead4; }
    .st-inactive { background: rgba(251, 113, 133, .15); color: #fda4af; }
    .empty-state { padding: 36px 20px; text-align: center; color: var(--d-muted); }
    .empty-state i { display: block; font-size: 1.8rem; margin-bottom: 10px; color: #3b4f75; }

    .gs-item { display: flex; align-items: center; gap: 12px; padding: 12px 0; border-top: 1px solid var(--d-line); }
    .gs-item:first-child { border-top: 0; padding-top: 0; }
    .gs-item i { width: 34px; height: 34px; border-radius: 10px; display: grid; place-items: center; background: rgba(251, 113, 133, .13); color: var(--d-coral); flex: none; }
    .gs-item b { display: block; font-size: .9rem; }
    .gs-item small { color: var(--d-muted); font-size: .76rem; }

    @media (max-width: 991px) {
        .fleet { grid-template-columns: 1fr; }
        .fleet-side { border-left: 0; border-top: 1px solid var(--d-line); }
        .fleet-orbit { opacity: .45; }
        .sat-table .hide-sm { display: none; }
    }
    @media (prefers-reduced-motion: reduce) {
        .fleet-dot, .fleet-orbit .spin { animation: none; }
        .fleet-bar > span { transition: none; }
    }
</style>

<div class="dash">

    {{-- ===== Fleet status ===== --}}
    <section class="fleet" aria-label="Fleet status">
        <svg class="fleet-orbit" viewBox="0 0 420 420" aria-hidden="true">
            <ellipse class="ring" cx="210" cy="210" rx="200" ry="200"/>
            <ellipse class="ring" cx="210" cy="210" rx="150" ry="150"/>
            <ellipse class="ring" cx="210" cy="210" rx="100" ry="100"/>
            <g class="spin"><circle cx="410" cy="210" r="5" fill="#38bdf8"/></g>
            <g class="spin rev"><circle cx="60" cy="210" r="4" fill="#a78bfa"/></g>
        </svg>

        <div class="fleet-main">
            <div class="fleet-state">
                <span class="fleet-dot {{ $allActive ? '' : 'warn' }}"></span>
                {{ $allActive ? 'All systems nominal' : 'Some satellites need attention' }}
            </div>
            <div class="fleet-headline">
                {{ $active_satellites }} of {{ $total_satellites }} satellites are active
                <small>Monitored from {{ $total_ground_stations }} ground {{ Str::plural('station', $total_ground_stations) }}</small>
            </div>
            <div class="fleet-bar" role="progressbar" aria-valuenow="{{ $activePct }}" aria-valuemin="0" aria-valuemax="100">
                <span data-width="{{ $activePct }}%"></span>
            </div>
            <div class="fleet-bar-meta"><span>Fleet availability</span><span>{{ $activePct }}%</span></div>
        </div>

        <div class="fleet-side">
            <div class="fleet-clock" id="utcClock">--:--:-- UTC</div>
            <div class="fleet-date" id="utcDate">&nbsp;</div>
            <div class="fleet-actions">
                <a href="{{ route('satellites.index') }}" class="primary"><i class="fas fa-satellite mr-1"></i> Manage satellites</a>
                <a href="{{ route('ground-stations.index') }}"><i class="fas fa-broadcast-tower mr-1"></i> Ground stations</a>
            </div>
        </div>
    </section>

    {{-- ===== Stat cards ===== --}}
    <div class="row">
        <div class="col-xl-3 col-sm-6 mb-4">
            <div class="d-card stat" style="--sc: var(--d-cyan)">
                <div class="stat-top">
                    <div><div class="stat-label">Total Satellites</div><div class="stat-value" data-count="{{ $total_satellites }}">0</div></div>
                    <div class="stat-icon"><i class="fas fa-satellite"></i></div>
                </div>
                <a href="{{ route('satellites.index') }}" class="stat-foot"><span>{{ $orbitRows->count() }} orbit {{ Str::plural('type', $orbitRows->count()) }}</span><i class="fas fa-chevron-right"></i></a>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6 mb-4">
            <div class="d-card stat" style="--sc: var(--d-teal)">
                <div class="stat-top">
                    <div><div class="stat-label">Active Satellites</div><div class="stat-value" data-count="{{ $active_satellites }}">0</div></div>
                    <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
                </div>
                <a href="{{ route('satellites.index', ['status' => 'active']) }}" class="stat-foot"><span>{{ $activePct }}% of fleet</span><i class="fas fa-chevron-right"></i></a>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6 mb-4">
            <div class="d-card stat" style="--sc: var(--d-amber)">
                <div class="stat-top">
                    <div><div class="stat-label">Inactive Satellites</div><div class="stat-value" data-count="{{ $inactive_satellites }}">0</div></div>
                    <div class="stat-icon"><i class="fas fa-pause-circle"></i></div>
                </div>
                <a href="{{ route('satellites.index', ['status' => 'inactive']) }}" class="stat-foot"><span>{{ $inactive_satellites == 0 ? 'Nothing to review' : 'Needs review' }}</span><i class="fas fa-chevron-right"></i></a>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6 mb-4">
            <div class="d-card stat" style="--sc: var(--d-coral)">
                <div class="stat-top">
                    <div><div class="stat-label">Ground Stations</div><div class="stat-value" data-count="{{ $total_ground_stations }}">0</div></div>
                    <div class="stat-icon"><i class="fas fa-broadcast-tower"></i></div>
                </div>
                <a href="{{ route('ground-stations.index') }}" class="stat-foot"><span>{{ $perSat }} per satellite</span><i class="fas fa-chevron-right"></i></a>
            </div>
        </div>
    </div>

    {{-- ===== Charts ===== --}}
    <div class="row">
        <div class="col-lg-4 mb-4">
            <div class="d-card">
                <div class="d-head"><h3 class="d-title"><i class="fas fa-chart-pie"></i>Orbit Distribution</h3></div>
                <div class="d-body">
                    <div class="chart-wrap" style="height:210px"><canvas id="orbitChart"></canvas></div>
                    <ul class="legend-list">
                        @forelse($orbitRows as $r)
                            <li>
                                <span class="sw" style="background: {{ $r['color'] }}"></span>
                                <span>{{ $r['label'] }}</span>
                                <span class="cnt">{{ $r['count'] }}</span>
                                <span class="pct">{{ $r['pct'] }}%</span>
                            </li>
                        @empty
                            <li><span></span><span class="d-sub">No orbit data yet</span><span></span><span></span></li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-lg-8 mb-4">
            <div class="d-card">
                <div class="d-head">
                    <h3 class="d-title"><i class="fas fa-flag"></i>Top 5 Countries</h3>
                    <span class="d-sub">Satellites per operator country</span>
                </div>
                <div class="d-body">
                    <div class="chart-wrap" style="height:330px"><canvas id="countryChart"></canvas></div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== Health, insights, quick access ===== --}}
    <div class="row">
        <div class="col-lg-4 mb-4">
            <div class="d-card">
                <div class="d-head"><h3 class="d-title"><i class="fas fa-heartbeat"></i>Fleet Health</h3></div>
                <div class="d-body">
                    <div class="split" aria-label="Active vs inactive">
                        <span class="a" style="width: {{ $activePct }}%"></span>
                        <span class="i" style="width: {{ $inactPct }}%"></span>
                    </div>
                    <div class="split-legend">
                        <span><i class="dot" style="background:#2dd4bf"></i>Active <b>{{ $active_satellites }}</b></span>
                        <span><i class="dot" style="background:#fbbf24"></i>Inactive <b>{{ $inactive_satellites }}</b></span>
                    </div>

                    <div style="margin-top:22px">
                        @if($topOrbit)
                            <div class="insight">
                                <i class="fas fa-circle-notch"></i>
                                <div><b>{{ $topOrbit['label'] }} is the main orbit</b><span>{{ $topOrbit['count'] }} satellites, {{ $topOrbit['pct'] }}% of the fleet</span></div>
                            </div>
                        @endif
                        @if($topCountry)
                            <div class="insight">
                                <i class="fas fa-flag"></i>
                                <div><b>{{ $topCountry['label'] }} leads by country</b><span>{{ $topCountry['count'] }} satellites registered</span></div>
                            </div>
                        @endif
                        <div class="insight">
                            <i class="fas fa-broadcast-tower"></i>
                            <div><b>{{ $perSat }} stations per satellite</b><span>{{ $total_ground_stations }} stations for {{ $total_satellites }} satellites</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8 mb-4">
            <div class="d-card">
                <div class="d-head"><h3 class="d-title"><i class="fas fa-bolt"></i>Quick Access</h3></div>
                <div class="d-body">
                    <div class="quick">
                        @foreach($quick as [$label, $icon, $url, $desc, $tag])
                            <a href="{{ $url }}">
                                <i class="fas {{ $icon }} ic"></i>
                                <span><b>{{ $label }}@if($tag)<span class="tag">{{ $tag }}</span>@endif</b><small>{{ $desc }}</small></span>
                            </a>
                        @endforeach
                    </div>

                    {{-- Opsional: kirim $ground_stations dari controller untuk menampilkan daftar ini --}}
                    @isset($ground_stations)
                        <div style="margin-top:22px">
                            <div class="d-sub" style="margin-bottom:12px">Ground stations</div>
                            @foreach($ground_stations as $gs)
                                <div class="gs-item">
                                    <i class="fas fa-broadcast-tower"></i>
                                    <span>
                                        <b>{{ $gs->name }}</b>
                                        <small>{{ collect([$gs->location ?? null, $gs->country ?? null])->filter()->implode(', ') }}</small>
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @endisset
                </div>
            </div>
        </div>
    </div>

    {{-- ===== Recent satellites ===== --}}
    <div class="row">
        <div class="col-12 mb-4">
            <div class="d-card">
                <div class="d-head">
                    <h3 class="d-title"><i class="fas fa-list"></i>Recent Satellites</h3>
                    <a href="{{ route('satellites.index') }}" class="btn-ghost">View all</a>
                </div>
                <div class="table-responsive">
                    <table class="sat-table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th class="hide-sm">Country</th>
                                <th>Orbit Type</th>
                                <th class="hide-sm">Launch Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recent_satellites as $satellite)
                                <tr>
                                    <td>
                                        <div class="sat-name">
                                            <span class="sat-avatar">{{ strtoupper(Str::substr($satellite->name, 0, 2)) }}</span>
                                            <span>
                                                {{ $satellite->name }}
                                                @if(!empty($satellite->norad_id))<small>NORAD {{ $satellite->norad_id }}</small>@endif
                                            </span>
                                        </div>
                                    </td>
                                    <td class="hide-sm">{{ $satellite->country }}</td>
                                    <td><span class="pill {{ $orbitClass($satellite->orbit_type) }}">{{ $satellite->orbit_type }}</span></td>
                                    <td class="hide-sm">{{ $satellite->launch_date?->format('d M Y') ?? '-' }}</td>
                                    <td>
                                        @if($satellite->status == 'active')
                                            <span class="pill st-dot st-active">Active</span>
                                        @else
                                            <span class="pill st-dot st-inactive">Inactive</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5">
                                    <div class="empty-state"><i class="fas fa-satellite-dish"></i>No satellites yet. Add your first satellite to see it here.</div>
                                </td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
(function () {
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // ---- UTC clock ----
    const clockEl = document.getElementById('utcClock');
    const dateEl  = document.getElementById('utcDate');
    function tick() {
        const now = new Date();
        clockEl.textContent = now.toISOString().substr(11, 8) + ' UTC';
        dateEl.textContent  = now.toLocaleDateString('en-GB', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric', timeZone: 'UTC' });
    }
    tick(); setInterval(tick, 1000);

    // ---- Count-up + availability bar ----
    document.querySelectorAll('[data-count]').forEach(el => {
        const target = parseInt(el.dataset.count, 10) || 0;
        if (reduceMotion || target === 0) { el.textContent = target; return; }
        const start = performance.now(), dur = 900;
        (function step(t) {
            const p = Math.min((t - start) / dur, 1);
            el.textContent = Math.round(target * (1 - Math.pow(1 - p, 3)));
            if (p < 1) requestAnimationFrame(step);
        })(start);
    });
    const bar = document.querySelector('.fleet-bar > span');
    requestAnimationFrame(() => { bar.style.width = bar.dataset.width; });

    // ---- Charts (tema gelap) ----
    Chart.defaults.font.family = getComputedStyle(document.body).fontFamily;
    Chart.defaults.color = '#8fa3c4';
    Chart.defaults.animation = reduceMotion ? false : { duration: 900 };

    const tooltip = { backgroundColor: '#0a1730', borderColor: 'rgba(255,255,255,.12)', borderWidth: 1, padding: 10, cornerRadius: 8, titleColor: '#eaf1ff', bodyColor: '#eaf1ff' };

    // Orbit: doughnut, total di tengah
    const orbitRows  = {!! json_encode($orbitRows->values()) !!};
    const orbitTotal = orbitRows.reduce((a, r) => a + r.count, 0);
    const centerText = {
        id: 'centerText',
        afterDraw(chart) {
            const { ctx, chartArea: a } = chart, x = (a.left + a.right) / 2, y = (a.top + a.bottom) / 2;
            ctx.save(); ctx.textAlign = 'center'; ctx.textBaseline = 'middle';
            ctx.fillStyle = '#eaf1ff'; ctx.font = '700 30px ' + Chart.defaults.font.family; ctx.fillText(orbitTotal, x, y - 8);
            ctx.fillStyle = '#8fa3c4'; ctx.font = '400 12px ' + Chart.defaults.font.family; ctx.fillText('satellites', x, y + 16);
            ctx.restore();
        }
    };
    new Chart(document.getElementById('orbitChart').getContext('2d'), {
        type: 'doughnut',
        data: { labels: orbitRows.map(r => r.label), datasets: [{ data: orbitRows.map(r => r.count), backgroundColor: orbitRows.map(r => r.color), borderWidth: 3, borderColor: '#101f3c', hoverOffset: 6 }] },
        options: { responsive: true, maintainAspectRatio: false, cutout: '72%', plugins: { legend: { display: false }, tooltip } },
        plugins: [centerText]
    });

    // Country: bar dengan gradasi cyan ke biru
    const countryRows = {!! json_encode($countryRows->values()) !!};
    const cctx = document.getElementById('countryChart').getContext('2d');
    const grad = cctx.createLinearGradient(0, 0, 0, 330);
    grad.addColorStop(0, '#38bdf8'); grad.addColorStop(1, '#2f86ff');
    new Chart(cctx, {
        type: 'bar',
        data: { labels: countryRows.map(r => r.label), datasets: [{ label: 'Satellites', data: countryRows.map(r => r.count), backgroundColor: grad, borderRadius: 8, borderSkipped: false, maxBarThickness: 52 }] },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false }, tooltip },
            scales: {
                x: { grid: { display: false }, border: { display: false } },
                y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: 'rgba(255,255,255,.06)' }, border: { display: false } }
            }
        }
    });
})();
</script>
@endpush