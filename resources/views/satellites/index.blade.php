@extends('layouts.admin')

@section('title', 'Satellites')
@section('page-title', 'Satellites Management')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
    <li class="breadcrumb-item active">Satellites</li>
@endsection

@section('content')
@php
    use Illuminate\Support\Str;

    $orbitClass = fn ($t) => match (strtoupper((string) $t)) {
        'LEO' => 'orb-leo',
        'MEO' => 'orb-meo',
        'GEO' => 'orb-geo',
        default => 'orb-other',
    };
@endphp

<style>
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
    .content-header .breadcrumb-item,
    .content-header .breadcrumb-item a,
    .content-header .breadcrumb-item.active { color: var(--d-muted) !important; }
    .content-header .breadcrumb-item a:hover { color: var(--d-cyan) !important; }
    .main-header.navbar { background: var(--d-bg2) !important; border-bottom: 1px solid var(--d-line) !important; }
    .main-header .nav-link, .main-header .navbar-nav .nav-link { color: var(--d-muted) !important; }
    .main-header .nav-link:hover { color: var(--d-ink) !important; }
    .main-footer { background: var(--d-bg2) !important; border-top: 1px solid var(--d-line) !important; color: var(--d-muted) !important; }

    .mc-page { color: var(--d-ink); }
    .mc-card {
        background: var(--d-card);
        border: 1px solid var(--d-line);
        border-radius: var(--d-radius);
        overflow: hidden;
    }

    .mc-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 18px 22px;
        border-bottom: 1px solid var(--d-line);
        background: linear-gradient(135deg, rgba(16, 31, 60, 0.96), rgba(12, 24, 48, 0.96));
    }

    .mc-title {
        margin: 0;
        font-size: 1.05rem;
        font-weight: 600;
        color: var(--d-ink);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .mc-title i {
        color: var(--d-cyan);
    }

    .mc-sub {
        display: block;
        font-size: .78rem;
        color: var(--d-muted);
        margin-top: 2px;
    }

    .mc-btn-sync-all {
        background: rgba(45, 212, 191, 0.14);
        color: #5eead4;
        border: 1px solid rgba(45, 212, 191, 0.38);
        border-radius: 9px;
        padding: 7px 14px;
        font-size: .82rem;
        font-weight: 600;
        transition: all .16s ease;
    }

    .mc-btn-sync-all:hover {
        background: rgba(45, 212, 191, 0.24);
        color: #ffffff;
    }

    .mc-btn-primary {
        background: var(--d-blue);
        color: #ffffff;
        border: 1px solid rgba(56, 189, 248, 0.35);
        border-radius: 9px;
        padding: 7px 15px;
        font-size: .82rem;
        font-weight: 600;
        box-shadow: 0 4px 14px rgba(47, 134, 255, .32);
        transition: all .16s ease;
        text-decoration: none;
    }

    .mc-btn-primary:hover {
        background: #4b99ff;
        color: #ffffff;
        text-decoration: none;
    }

    /* Filter Bar */
    .mc-filter-box {
        padding: 18px 22px;
        background: rgba(255, 255, 255, .02);
        border-bottom: 1px solid var(--d-line);
    }

    .mc-input, .mc-select {
        background-color: var(--d-bg2) !important;
        border: 1px solid rgba(255, 255, 255, .12) !important;
        color: var(--d-ink) !important;
        border-radius: 9px !important;
        font-size: .86rem;
        height: 38px;
    }

    .mc-input::placeholder {
        color: var(--d-muted) !important;
    }

    .mc-input:focus, .mc-select:focus {
        border-color: var(--d-cyan) !important;
        box-shadow: 0 0 0 3px rgba(56, 189, 248, .16) !important;
    }

    .mc-select option {
        background-color: #0c1830;
        color: #eaf1ff;
    }

    .mc-btn-search {
        background: rgba(56, 189, 248, .16);
        color: var(--d-cyan);
        border: 1px solid rgba(56, 189, 248, .38);
        border-radius: 9px;
        height: 38px;
        padding: 0 14px;
        font-size: .84rem;
        font-weight: 600;
        transition: all .15s ease;
    }

    .mc-btn-search:hover {
        background: rgba(56, 189, 248, .26);
        color: #ffffff;
    }

    .mc-btn-reset {
        background: rgba(255, 255, 255, .06);
        color: var(--d-muted);
        border: 1px solid var(--d-line);
        border-radius: 9px;
        height: 38px;
        padding: 0 14px;
        font-size: .84rem;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all .15s ease;
        text-decoration: none;
    }

    .mc-btn-reset:hover {
        background: rgba(255, 255, 255, .12);
        color: var(--d-ink);
        text-decoration: none;
    }

    /* Table */
    .sat-table {
        width: 100%;
        margin: 0;
        border-collapse: collapse;
        color: var(--d-ink);
    }

    .sat-table th {
        padding: 13px 18px;
        font-size: .75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .04em;
        color: var(--d-muted);
        background: rgba(255, 255, 255, .03);
        border-bottom: 1px solid var(--d-line);
        text-align: left;
        white-space: nowrap;
    }

    .sat-table td {
        padding: 14px 18px;
        border-bottom: 1px solid var(--d-line);
        vertical-align: middle;
        font-size: .88rem;
    }

    .sat-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .sat-table tbody tr {
        transition: background .15s ease;
    }

    .sat-table tbody tr:hover {
        background: rgba(56, 189, 248, .05);
    }

    .sat-name {
        display: flex;
        align-items: center;
        gap: 12px;
        font-weight: 600;
    }

    .sat-name small {
        display: block;
        font-weight: 400;
        color: var(--d-muted);
        font-size: .74rem;
    }

    .sat-avatar {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: grid;
        place-items: center;
        background: rgba(56, 189, 248, .14);
        color: var(--d-cyan);
        font-size: .78rem;
        font-weight: 700;
        flex: none;
    }

    .pill {
        display: inline-block;
        padding: 3px 11px;
        border-radius: 999px;
        font-size: .74rem;
        font-weight: 600;
    }

    .orb-leo   { background: rgba(56, 189, 248, .15); color: #7dd3fc; }
    .orb-meo   { background: rgba(167, 139, 250, .16); color: #c4b5fd; }
    .orb-geo   { background: rgba(251, 191, 36, .16); color: #fcd34d; }
    .orb-other { background: rgba(148, 163, 184, .16); color: #cbd5e1; }

    .st-dot::before {
        content: "";
        display: inline-block;
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
        margin-right: 6px;
    }

    .st-active   { background: rgba(45, 212, 191, .15); color: #5eead4; }
    .st-inactive { background: rgba(251, 113, 133, .15); color: #fda4af; }

    .gs-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: .82rem;
        color: #cbd5e1;
    }

    .gs-chip i {
        color: var(--d-coral);
        font-size: .76rem;
    }

    /* Action Icon Buttons */
    .act-group {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        flex-wrap: nowrap;
    }

    .act-btn {
        width: 31px;
        height: 31px;
        border-radius: 8px;
        display: inline-grid;
        place-items: center;
        font-size: .78rem;
        border: 1px solid transparent;
        transition: all .15s ease;
        text-decoration: none;
    }

    .act-view { background: rgba(56, 189, 248, .14); color: #7dd3fc; border-color: rgba(56, 189, 248, .28); }
    .act-view:hover { background: rgba(56, 189, 248, .26); color: #fff; text-decoration: none; }

    .act-edit { background: rgba(251, 191, 36, .14); color: #fcd34d; border-color: rgba(251, 191, 36, .28); }
    .act-edit:hover { background: rgba(251, 191, 36, .26); color: #fff; text-decoration: none; }

    .act-del { background: rgba(251, 113, 133, .14); color: #fda4af; border-color: rgba(251, 113, 133, .28); }
    .act-del:hover { background: rgba(251, 113, 133, .26); color: #fff; }

    .act-sync { background: rgba(45, 212, 191, .14); color: #5eead4; border-color: rgba(45, 212, 191, .28); }
    .act-sync:hover { background: rgba(45, 212, 191, .26); color: #fff; }

    .empty-state {
        padding: 40px 20px;
        text-align: center;
        color: var(--d-muted);
    }

    .empty-state i {
        display: block;
        font-size: 1.9rem;
        margin-bottom: 10px;
        color: #3b4f75;
    }

    /* Pagination Dark Theme */
    .mc-footer {
        padding: 14px 22px;
        border-top: 1px solid var(--d-line);
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .mc-footer .pagination { margin-bottom: 0; }
    .mc-footer .page-link {
        background-color: var(--d-bg2);
        border-color: var(--d-line);
        color: var(--d-muted);
    }
    .mc-footer .page-link:hover {
        background-color: var(--d-card2);
        color: var(--d-cyan);
    }
    .mc-footer .page-item.active .page-link {
        background-color: var(--d-blue);
        border-color: var(--d-blue);
        color: #ffffff;
    }
    .mc-footer .page-item.disabled .page-link {
        background-color: rgba(12, 24, 48, 0.5);
        border-color: var(--d-line);
        color: #475569;
    }
</style>

<div class="mc-page">
    <div class="mc-card">
        <div class="mc-head">
            <div>
                <h3 class="mc-title"><i class="fas fa-satellite"></i> List of Satellites</h3>
                <span class="mc-sub">Total {{ $satellites->total() }} registered orbital assets</span>
            </div>

            @if(auth()->user()->role === 'admin')
                <div class="d-flex flex-wrap align-items-center" style="gap: 8px;">
                    <form action="{{ route('satellites.sync-all-tle') }}" method="POST" class="d-inline" onsubmit="if(confirm('Sinkronisasi data TLE terbaru untuk semua satelit aktif?')){ const btn = this.querySelector('button'); btn.disabled = true; btn.innerHTML = '<i class=\'fas fa-spinner fa-spin mr-1\'></i> Syncing...'; return true; } return false;">
                        @csrf
                        <button type="submit" class="btn mc-btn-sync-all">
                            <i class="fas fa-sync-alt mr-1"></i> Sync All Active TLE
                        </button>
                    </form>

                    <a href="{{ route('satellites.create') }}" class="mc-btn-primary">
                        <i class="fas fa-plus mr-1"></i> Add New Satellite
                    </a>
                </div>
            @endif
        </div>

        <div class="mc-filter-box">
            <form method="GET" action="{{ route('satellites.index') }}">
                <div class="row">
                    <div class="col-md-3 mb-2 mb-md-0">
                        <input type="text" name="search" class="form-control mc-input" placeholder="Search by name..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2 mb-2 mb-md-0">
                        <select name="country" class="form-control mc-select">
                            <option value="">All Countries</option>
                            @foreach($countries as $country)
                                <option value="{{ $country }}" {{ request('country') == $country ? 'selected' : '' }}>
                                    {{ $country }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 mb-2 mb-md-0">
                        <select name="orbit" class="form-control mc-select">
                            <option value="">All Orbits</option>
                            <option value="LEO" {{ request('orbit') == 'LEO' ? 'selected' : '' }}>LEO</option>
                            <option value="MEO" {{ request('orbit') == 'MEO' ? 'selected' : '' }}>MEO</option>
                            <option value="GEO" {{ request('orbit') == 'GEO' ? 'selected' : '' }}>GEO</option>
                        </select>
                    </div>
                    <div class="col-md-2 mb-2 mb-md-0">
                        <select name="status" class="form-control mc-select">
                            <option value="">All Status</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                    <div class="col-md-3 d-flex" style="gap: 8px;">
                        <button type="submit" class="btn mc-btn-search">
                            <i class="fas fa-search mr-1"></i> Search
                        </button>
                        <a href="{{ route('satellites.index') }}" class="mc-btn-reset">
                            <i class="fas fa-redo"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="sat-table">
                <thead>
                    <tr>
                        <th width="5%">#</th>
                        <th>Name</th>
                        <th>Country</th>
                        <th>Orbit</th>
                        <th>Epoch</th>
                        <th>Launch Date</th>
                        <th>Ground Station</th>
                        <th>Status</th>
                        <th width="15%">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($satellites as $satellite)
                        <tr>
                            <td style="color: var(--d-muted);">{{ $loop->iteration + ($satellites->currentPage() - 1) * $satellites->perPage() }}</td>
                            <td>
                                <div class="sat-name">
                                    <span class="sat-avatar">{{ strtoupper(Str::substr($satellite->name, 0, 2)) }}</span>
                                    <span>
                                        {{ $satellite->name }}
                                        @if(!empty($satellite->norad_id))
                                            <small>NORAD {{ $satellite->norad_id }}</small>
                                        @endif
                                    </span>
                                </div>
                            </td>
                            <td>{{ $satellite->country }}</td>
                            <td><span class="pill {{ $orbitClass($satellite->orbit_type) }}">{{ $satellite->orbit_type }}</span></td>
                            <td><small style="color: var(--d-muted); font-variant-numeric: tabular-nums;">{{ $satellite->epoch }}</small></td>
                            <td style="font-variant-numeric: tabular-nums;">{{ $satellite->launch_date->format('Y-m-d') }}</td>
                            <td>
                                @if($satellite->groundStation)
                                    <span class="gs-chip">
                                        <i class="fas fa-broadcast-tower"></i>
                                        {{ $satellite->groundStation->name }}
                                    </span>
                                @else
                                    <span style="color: var(--d-muted);">-</span>
                                @endif
                            </td>
                            <td>
                                @if($satellite->status == 'active')
                                    <span class="pill st-dot st-active">Active</span>
                                @else
                                    <span class="pill st-dot st-inactive">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <div class="act-group">
                                    <a href="{{ route('satellites.show', $satellite) }}" class="act-btn act-view" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    @if(auth()->user()->role === 'admin')
                                        <a href="{{ route('satellites.edit', $satellite) }}" class="act-btn act-edit" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('satellites.destroy', $satellite) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="act-btn act-del" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                        <form action="{{ route('satellites.sync-tle', $satellite) }}" method="POST" class="d-inline" onsubmit="return confirm('Tarik data TLE terbaru untuk {{ $satellite->name }}?')">
                                            @csrf
                                            <button type="submit" class="act-btn act-sync" title="Update TLE dari Server">
                                                <i class="fas fa-sync-alt"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9">
                                <div class="empty-state">
                                    <i class="fas fa-satellite-dish"></i>
                                    No satellites found
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($satellites->hasPages())
            <div class="mc-footer">
                <small style="color: var(--d-muted);">
                    Showing {{ $satellites->firstItem() }}–{{ $satellites->lastItem() }} of {{ $satellites->total() }} satellites
                </small>
                <div>
                    {{ $satellites->links() }}
                </div>
            </div>
        @endif
    </div>
</div>
@endsection