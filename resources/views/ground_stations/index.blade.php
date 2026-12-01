@extends('layouts.admin')

@section('title', 'Ground Stations')
@section('page-title', 'Ground Stations Management')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
    <li class="breadcrumb-item active">Ground Stations</li>
@endsection

@push('styles')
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

    .mc-gs-wrap { color: var(--d-ink); }
    .mc-card {
        background: var(--d-card);
        border: 1px solid var(--d-line);
        border-radius: var(--d-radius);
        overflow: hidden;
        margin-bottom: 20px;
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
        color: var(--d-coral);
    }

    .mc-sub {
        display: block;
        font-size: .78rem;
        color: var(--d-muted);
        margin-top: 2px;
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

    .gs-table {
        width: 100%;
        margin: 0;
        border-collapse: collapse;
        color: var(--d-ink);
    }

    .gs-table th {
        padding: 13px 18px;
        font-size: .74rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .04em;
        color: var(--d-muted);
        background: rgba(255, 255, 255, .03);
        border-bottom: 1px solid var(--d-line);
        text-align: left;
        white-space: nowrap;
    }

    .gs-table td {
        padding: 14px 18px;
        border-bottom: 1px solid var(--d-line);
        vertical-align: middle;
        font-size: .88rem;
    }

    .gs-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .gs-table tbody tr:hover {
        background: rgba(56, 189, 248, .05);
    }

    .gs-photo {
        width: 68px;
        height: 48px;
        object-fit: cover;
        border-radius: 9px;
        border: 1px solid rgba(56, 189, 248, .28);
        box-shadow: 0 4px 12px rgba(2, 6, 23, .35);
    }

    .gs-photo-placeholder {
        width: 68px;
        height: 48px;
        border-radius: 9px;
        display: inline-grid;
        place-items: center;
        background: rgba(255, 255, 255, .04);
        border: 1px dashed rgba(255, 255, 255, .14);
        color: var(--d-muted);
    }

    .gs-coord {
        font-size: .8rem;
        color: #cbd5e1;
        font-variant-numeric: tabular-nums;
        display: block;
        margin-bottom: 3px;
    }

    .gs-coord i {
        color: var(--d-coral);
        margin-right: 5px;
    }

    .gs-alt {
        font-size: .76rem;
        color: var(--d-muted);
        font-variant-numeric: tabular-nums;
        display: block;
    }

    .gs-alt i {
        color: var(--d-cyan);
        margin-right: 5px;
    }

    .pill-sat-count {
        display: inline-block;
        padding: 3px 11px;
        border-radius: 999px;
        font-size: .74rem;
        font-weight: 600;
        background: rgba(56, 189, 248, .15);
        color: #7dd3fc;
        font-variant-numeric: tabular-nums;
    }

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
@endpush

@section('content')
<div class="mc-gs-wrap">
    <div class="mc-card">
        <div class="mc-head">
            <div>
                <h3 class="mc-title"><i class="fas fa-broadcast-tower"></i> List of Ground Stations</h3>
                <span class="mc-sub">Total {{ $groundStations->total() }} ground station locations</span>
            </div>

            @if(auth()->user()->role === 'admin')
                <div>
                    <a href="{{ route('ground-stations.create') }}" class="mc-btn-primary">
                        <i class="fas fa-plus mr-1"></i> Add New Ground Station
                    </a>
                </div>
            @endif
        </div>

        <div class="table-responsive">
            <table class="gs-table">
                <thead>
                    <tr>
                        <th width="5%">#</th>
                        <th width="10%" class="text-center">Photo</th>
                        <th>Station Name</th>
                        <th>Location</th>
                        <th>Country</th>
                        <th>Coordinates & Altitude</th>
                        <th>Satellites</th>
                        <th width="15%" class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($groundStations as $gs)
                        <tr>
                            <td style="color: var(--d-muted);">{{ $loop->iteration + ($groundStations->currentPage() - 1) * $groundStations->perPage() }}</td>
                            <td class="text-center">
                                @if($gs->image)
                                    <img src="{{ asset('storage/' . $gs->image) }}"
                                         alt="{{ $gs->name }}"
                                         class="gs-photo">
                                @else
                                    <span class="gs-photo-placeholder" title="No photo available">
                                        <i class="fas fa-satellite-dish"></i>
                                    </span>
                                @endif
                            </td>
                            <td><strong>{{ $gs->name }}</strong></td>
                            <td>{{ $gs->location }}</td>
                            <td>{{ $gs->country }}</td>
                            <td>
                                <span class="gs-coord">
                                    <i class="fas fa-map-marker-alt"></i>
                                    {{ number_format($gs->latitude, 4) }}, {{ number_format($gs->longitude, 4) }}
                                </span>
                                <span class="gs-alt">
                                    <i class="fas fa-mountain"></i>
                                    Alt: {{ $gs->altitude ? $gs->altitude . ' m' : '-' }}
                                </span>
                            </td>
                            <td>
                                <span class="pill-sat-count">{{ $gs->satellites_count }} satellites</span>
                            </td>
                            <td class="text-center">
                                <div class="act-group justify-content-center">
                                    <a href="{{ route('ground-stations.show', $gs) }}" class="act-btn act-view" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    @if(auth()->user()->role === 'admin')
                                        <a href="{{ route('ground-stations.edit', $gs) }}" class="act-btn act-edit" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('ground-stations.destroy', $gs) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this ground station?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="act-btn act-del" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="empty-state">
                                    <i class="fas fa-satellite-dish"></i>
                                    No ground stations found
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($groundStations->hasPages())
            <div class="mc-footer">
                <small style="color: var(--d-muted);">
                    Showing {{ $groundStations->firstItem() }}–{{ $groundStations->lastItem() }} of {{ $groundStations->total() }} ground stations
                </small>
                <div>
                    {{ $groundStations->links() }}
                </div>
            </div>
        @endif
    </div>
</div>
@endsection