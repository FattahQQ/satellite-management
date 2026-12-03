@extends('layouts.admin')

@section('title', 'Ground Station Details')
@section('page-title', 'Ground Station Details')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
    <li class="breadcrumb-item"><a href="{{ route('ground-stations.index') }}">Ground Stations</a></li>
    <li class="breadcrumb-item active">{{ $groundStation->name }}</li>
@endsection

@push('styles')
<style>
    .mc-gs-detail { color: var(--d-ink); }

    .mc-card {
        background: var(--d-card);
        border: 1px solid var(--d-line);
        border-radius: var(--d-radius, 14px);
        overflow: hidden;
    }

    .mc-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 15px 20px;
        border-bottom: 1px solid var(--d-line);
        background: linear-gradient(135deg, rgba(16, 31, 60, 0.96), rgba(12, 24, 48, 0.96));
    }

    .mc-title {
        margin: 0;
        font-size: .98rem;
        font-weight: 600;
        color: var(--d-ink);
        display: flex;
        align-items: center;
        gap: 9px;
    }

    .mc-img-box {
        min-height: 220px;
        padding: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--d-bg2);
    }

    .mc-gs-img {
        max-height: 210px;
        object-fit: cover;
        border-radius: 10px;
        border: 1px solid rgba(56, 189, 248, .28);
        box-shadow: 0 8px 20px rgba(2, 6, 23, .45);
    }

    .mc-no-img {
        text-align: center;
        color: var(--d-muted);
    }

    .mc-no-img i {
        color: rgba(143, 163, 196, .42);
    }

    .mc-btn-edit {
        background: rgba(251, 191, 36, .16);
        color: #fde68a;
        border: 1px solid rgba(251, 191, 36, .38);
        border-radius: 8px;
        padding: 4px 11px;
        font-size: .78rem;
        font-weight: 600;
        text-decoration: none;
        transition: all .15s ease;
    }

    .mc-btn-edit:hover {
        background: rgba(251, 191, 36, .28);
        color: #ffffff;
        text-decoration: none;
    }

    .mc-info-table {
        width: 100%;
        border-collapse: collapse;
    }

    .mc-info-table tr {
        border-bottom: 1px solid rgba(255, 255, 255, .04);
    }

    .mc-info-table tr:last-child {
        border-bottom: 0;
    }

    .mc-info-table th {
        width: 36%;
        padding: 8px 10px 8px 0;
        font-size: .82rem;
        font-weight: 600;
        color: var(--d-muted);
        vertical-align: top;
    }

    .mc-info-table td {
        padding: 8px 0;
        font-size: .86rem;
        color: var(--d-ink);
        vertical-align: top;
        word-break: break-word;
    }

    .mc-mono {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: .82rem;
        color: var(--d-cyan);
    }

    .mc-divider {
        border: 0;
        border-top: 1px solid var(--d-line);
        margin: 14px 0 12px;
    }

    .mc-meta-line {
        font-size: .76rem;
        color: var(--d-muted);
    }

    .mc-sat-table {
        width: 100%;
        margin: 0;
        border-collapse: collapse;
        color: var(--d-ink);
    }

    .mc-sat-table th {
        padding: 12px 16px;
        font-size: .74rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .04em;
        color: var(--d-muted);
        background: rgba(255, 255, 255, .03);
        border-bottom: 1px solid var(--d-line);
    }

    .mc-sat-table td {
        padding: 12px 16px;
        border-bottom: 1px solid var(--d-line);
        vertical-align: middle;
        font-size: .86rem;
    }

    .mc-sat-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .mc-sat-table tbody tr:hover {
        background: rgba(56, 189, 248, .05);
    }

    .mc-badge-orbit {
        background: rgba(56, 189, 248, .15);
        color: var(--d-cyan);
        border: 1px solid rgba(56, 189, 248, .35);
        border-radius: 6px;
        padding: 3px 9px;
        font-size: .74rem;
        font-weight: 700;
    }

    .mc-badge-active {
        background: rgba(45, 212, 191, .15);
        color: var(--d-teal);
        border: 1px solid rgba(45, 212, 191, .35);
        border-radius: 6px;
        padding: 3px 9px;
        font-size: .74rem;
        font-weight: 700;
    }

    .mc-badge-inactive {
        background: rgba(251, 113, 133, .16);
        color: var(--d-coral);
        border: 1px solid rgba(251, 113, 133, .35);
        border-radius: 6px;
        padding: 3px 9px;
        font-size: .74rem;
        font-weight: 700;
    }

    .mc-btn-view {
        background: rgba(56, 189, 248, .14);
        color: var(--d-cyan);
        border: 1px solid rgba(56, 189, 248, .35);
        border-radius: 8px;
        padding: 4px 11px;
        font-size: .78rem;
        font-weight: 600;
        text-decoration: none;
        transition: all .15s ease;
    }

    .mc-btn-view:hover {
        background: rgba(56, 189, 248, .25);
        color: #ffffff;
        text-decoration: none;
    }

    .mc-empty-sat {
        padding: 44px 20px;
        text-align: center;
        color: var(--d-muted);
    }

    .mc-empty-sat i {
        color: rgba(143, 163, 196, .35);
    }
</style>
@endpush

@section('content')
<div class="mc-gs-detail">
    <div class="row">
        <div class="col-md-5">
            <div class="mc-card mb-3">
                <div class="mc-head">
                    <h3 class="mc-title"><i class="fas fa-image" style="color: var(--d-cyan);"></i> Station Image</h3>
                </div>
                <div class="mc-img-box">
                    @if($groundStation->image)
                        <img src="{{ asset('storage/' . $groundStation->image) }}"
                             alt="{{ $groundStation->name }}"
                             class="img-fluid mc-gs-img">
                    @else
                        <div class="mc-no-img">
                            <i class="fas fa-satellite-dish fa-4x"></i>
                            <p class="mt-3 mb-0 small">No image available</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="mc-card mb-3">
                <div class="mc-head">
                    <h3 class="mc-title"><i class="fas fa-broadcast-tower" style="color: var(--d-coral);"></i> Station Information</h3>
                    <div>
                        <a href="{{ route('ground-stations.edit', $groundStation) }}" class="mc-btn-edit">
                            <i class="fas fa-edit mr-1"></i> Edit
                        </a>
                    </div>
                </div>
                <div class="p-4">
                    <table class="mc-info-table">
                        <tr>
                            <th>Station Name:</th>
                            <td class="font-weight-bold">{{ $groundStation->name }}</td>
                        </tr>
                        <tr>
                            <th>Location:</th>
                            <td>{{ $groundStation->location }}</td>
                        </tr>
                        <tr>
                            <th>Country:</th>
                            <td>{{ $groundStation->country }}</td>
                        </tr>
                        <tr>
                            <th>Latitude:</th>
                            <td><span class="mc-mono">{{ number_format($groundStation->latitude, 7) }}&deg;</span></td>
                        </tr>
                        <tr>
                            <th>Longitude:</th>
                            <td><span class="mc-mono">{{ number_format($groundStation->longitude, 7) }}&deg;</span></td>
                        </tr>
                        <tr>
                            <th>Altitude:</th>
                            <td>
                                @if($groundStation->altitude)
                                    <span class="mc-mono">{{ $groundStation->altitude }}</span> <small style="color: var(--d-muted);">m</small>
                                @else
                                    <span style="color: var(--d-muted);">-</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Description:</th>
                            <td>{{ $groundStation->description ?: 'No description available' }}</td>
                        </tr>
                    </table>

                    <hr class="mc-divider">
                    <div class="row mc-meta-line">
                        <div class="col-12 mb-1">
                            <small><i class="fas fa-calendar mr-1"></i> Created: {{ $groundStation->created_at->format('d M Y H:i') }}</small>
                        </div>
                        <div class="col-12">
                            <small><i class="fas fa-edit mr-1"></i> Updated: {{ $groundStation->updated_at->format('d M Y H:i') }}</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-7">
            <div class="mc-card mb-3">
                <div class="mc-head">
                    <h3 class="mc-title">
                        <i class="fas fa-satellite" style="color: var(--d-teal);"></i>
                        Monitored Satellites ({{ $groundStation->satellites->count() }})
                    </h3>
                </div>
                <div class="p-0">
                    @if($groundStation->satellites->count() > 0)
                        <div class="table-responsive">
                            <table class="mc-sat-table">
                                <thead>
                                    <tr>
                                        <th class="pl-4">#</th>
                                        <th>Satellite Name</th>
                                        <th>Orbit</th>
                                        <th>Status</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($groundStation->satellites as $satellite)
                                        <tr>
                                            <td class="pl-4" style="color: var(--d-muted);">{{ $loop->iteration }}</td>
                                            <td class="font-weight-bold">{{ $satellite->name }}</td>
                                            <td><span class="mc-badge-orbit">{{ $satellite->orbit_type }}</span></td>
                                            <td>
                                                @if($satellite->status == 'active')
                                                    <span class="mc-badge-active">Active</span>
                                                @else
                                                    <span class="mc-badge-inactive">Inactive</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <a href="{{ route('satellites.show', $satellite) }}" class="mc-btn-view">
                                                    <i class="fas fa-eye mr-1"></i> View
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="mc-empty-sat">
                            <i class="fas fa-satellite-dish fa-3x mb-3"></i>
                            <p class="mb-0">No satellites assigned to this ground station</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection