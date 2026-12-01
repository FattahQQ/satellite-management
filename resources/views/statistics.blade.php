@extends('layouts.admin')

@section('title', 'Statistics')
@section('page-title', 'Satellite Statistics')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
    <li class="breadcrumb-item active">Statistics</li>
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

    .mc-stats-wrap { color: var(--d-ink); }

    /* Stat Cards */
    .mc-stat {
        background: var(--d-card);
        border: 1px solid var(--d-line);
        border-radius: var(--d-radius);
        padding: 18px 20px;
        position: relative;
        overflow: hidden;
        height: 100%;
    }

    .mc-stat::before {
        content: "";
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 3px;
        background: var(--sc);
        box-shadow: 0 0 16px var(--sc);
    }

    .mc-stat-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .mc-stat-label {
        font-size: .84rem;
        color: var(--d-muted);
    }

    .mc-stat-value {
        font-size: 2.2rem;
        font-weight: 700;
        line-height: 1.1;
        margin-top: 6px;
        color: var(--d-ink);
        font-variant-numeric: tabular-nums;
    }

    .mc-stat-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: grid;
        place-items: center;
        font-size: 1.1rem;
        color: var(--sc);
        background: color-mix(in srgb, var(--sc) 15%, transparent);
    }

    /* Panel Cards */
    .mc-card {
        background: var(--d-card);
        border: 1px solid var(--d-line);
        border-radius: var(--d-radius);
        overflow: hidden;
        height: 100%;
    }

    .mc-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px 20px;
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

    .mc-title i {
        color: var(--d-cyan);
    }

    .mc-body {
        padding: 20px;
    }

    /* Tables */
    .stats-table {
        width: 100%;
        margin: 0;
        border-collapse: collapse;
        color: var(--d-ink);
        font-variant-numeric: tabular-nums;
    }

    .stats-table th {
        padding: 12px 18px;
        font-size: .74rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .04em;
        color: var(--d-muted);
        background: rgba(255, 255, 255, .03);
        border-bottom: 1px solid var(--d-line);
        text-align: left;
    }

    .stats-table td {
        padding: 13px 18px;
        border-bottom: 1px solid var(--d-line);
        vertical-align: middle;
        font-size: .88rem;
    }

    .stats-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .stats-table tbody tr:hover {
        background: rgba(56, 189, 248, .05);
    }

    .mc-progress {
        height: 7px;
        border-radius: 999px;
        background: rgba(255, 255, 255, .08);
        overflow: hidden;
        margin-bottom: 5px;
    }

    .mc-progress-bar {
        height: 100%;
        border-radius: 999px;
        background: linear-gradient(90deg, #2f86ff, #38bdf8);
    }

    .mc-progress-bar.teal {
        background: linear-gradient(90deg, #2dd4bf, #38bdf8);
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
</style>
@endpush

@section('content')
@php
    $safeTotal = max((int) $total_satellites, 1);
    $orbitClass = fn ($t) => match (strtoupper((string) $t)) {
        'LEO' => 'orb-leo',
        'MEO' => 'orb-meo',
        'GEO' => 'orb-geo',
        default => 'orb-other',
    };
@endphp

<div class="mc-stats-wrap">
    <!-- Summary Cards -->
    <div class="row">
        <div class="col-lg-3 col-sm-6 mb-4">
            <div class="mc-stat" style="--sc: var(--d-cyan);">
                <div class="mc-stat-top">
                    <div>
                        <div class="mc-stat-label">Total Satellites</div>
                        <div class="mc-stat-value">{{ $total_satellites }}</div>
                    </div>
                    <div class="mc-stat-icon"><i class="fas fa-satellite"></i></div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-sm-6 mb-4">
            <div class="mc-stat" style="--sc: var(--d-teal);">
                <div class="mc-stat-top">
                    <div>
                        <div class="mc-stat-label">Active Satellites</div>
                        <div class="mc-stat-value">{{ $active_satellites }}</div>
                    </div>
                    <div class="mc-stat-icon"><i class="fas fa-check-circle"></i></div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-sm-6 mb-4">
            <div class="mc-stat" style="--sc: var(--d-amber);">
                <div class="mc-stat-top">
                    <div>
                        <div class="mc-stat-label">Inactive Satellites</div>
                        <div class="mc-stat-value">{{ $inactive_satellites }}</div>
                    </div>
                    <div class="mc-stat-icon"><i class="fas fa-times-circle"></i></div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-sm-6 mb-4">
            <div class="mc-stat" style="--sc: var(--d-coral);">
                <div class="mc-stat-top">
                    <div>
                        <div class="mc-stat-label">Ground Stations</div>
                        <div class="mc-stat-value">{{ $total_ground_stations }}</div>
                    </div>
                    <div class="mc-stat-icon"><i class="fas fa-broadcast-tower"></i></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row 1 -->
    <div class="row">
        <!-- Satellites by Orbit Type -->
        <div class="col-md-6 mb-4">
            <div class="mc-card">
                <div class="mc-head">
                    <h3 class="mc-title">
                        <i class="fas fa-chart-pie"></i>
                        Satellites by Orbit Type
                    </h3>
                </div>
                <div class="mc-body">
                    <canvas id="orbitChart" style="min-height: 300px; height: 300px; max-height: 300px;"></canvas>
                </div>
            </div>
        </div>

        <!-- Satellites by Status -->
        <div class="col-md-6 mb-4">
            <div class="mc-card">
                <div class="mc-head">
                    <h3 class="mc-title">
                        <i class="fas fa-chart-pie"></i>
                        Satellites by Status
                    </h3>
                </div>
                <div class="mc-body">
                    <canvas id="statusChart" style="min-height: 300px; height: 300px; max-height: 300px;"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row 2 -->
    <div class="row">
        <!-- Satellites by Country -->
        <div class="col-md-6 mb-4">
            <div class="mc-card">
                <div class="mc-head">
                    <h3 class="mc-title">
                        <i class="fas fa-chart-bar"></i>
                        Satellites by Country
                    </h3>
                </div>
                <div class="mc-body">
                    <canvas id="countryChart" style="min-height: 300px; height: 300px; max-height: 300px;"></canvas>
                </div>
            </div>
        </div>

        <!-- Ground Stations by Country -->
        <div class="col-md-6 mb-4">
            <div class="mc-card">
                <div class="mc-head">
                    <h3 class="mc-title">
                        <i class="fas fa-broadcast-tower" style="color: var(--d-coral);"></i>
                        Ground Stations by Country
                    </h3>
                </div>
                <div class="mc-body">
                    <canvas id="gsCountryChart" style="min-height: 300px; height: 300px; max-height: 300px;"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Monthly Launches -->
    <div class="row">
        <div class="col-md-12 mb-4">
            <div class="mc-card">
                <div class="mc-head">
                    <h3 class="mc-title">
                        <i class="fas fa-chart-line"></i>
                        Monthly Launches ({{ date('Y') }})
                    </h3>
                </div>
                <div class="mc-body">
                    <canvas id="monthlyChart" style="min-height: 250px; height: 250px; max-height: 250px;"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Tables -->
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="mc-card">
                <div class="mc-head">
                    <h3 class="mc-title"><i class="fas fa-flag"></i> Satellites by Country (Detailed)</h3>
                </div>
                <div class="table-responsive">
                    <table class="stats-table">
                        <thead>
                            <tr>
                                <th width="8%">#</th>
                                <th>Country</th>
                                <th width="15%">Count</th>
                                <th width="35%">Percentage</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($satellites_by_country as $index => $item)
                                @php $pctCountry = ($item->count / $safeTotal) * 100; @endphp
                                <tr>
                                    <td style="color: var(--d-muted);">{{ $index + 1 }}</td>
                                    <td class="font-weight-bold">{{ $item->country }}</td>
                                    <td>{{ $item->count }}</td>
                                    <td>
                                        <div class="mc-progress">
                                            <div class="mc-progress-bar" style="width: {{ $pctCountry }}%"></div>
                                        </div>
                                        <small style="color: var(--d-muted);">{{ number_format($pctCountry, 1) }}%</small>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4" style="color: var(--d-muted);">No data available</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="mc-card">
                <div class="mc-head">
                    <h3 class="mc-title"><i class="fas fa-circle-notch"></i> Satellites by Orbit Type (Detailed)</h3>
                </div>
                <div class="table-responsive">
                    <table class="stats-table">
                        <thead>
                            <tr>
                                <th>Orbit Type</th>
                                <th width="18%">Count</th>
                                <th width="42%">Percentage</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($satellites_by_orbit as $item)
                                @php $pctOrbit = ($item->count / $safeTotal) * 100; @endphp
                                <tr>
                                    <td>
                                        <span class="pill {{ $orbitClass($item->orbit_type) }}">{{ $item->orbit_type }}</span>
                                    </td>
                                    <td>{{ $item->count }}</td>
                                    <td>
                                        <div class="mc-progress">
                                            <div class="mc-progress-bar teal" style="width: {{ $pctOrbit }}%"></div>
                                        </div>
                                        <small style="color: var(--d-muted);">{{ number_format($pctOrbit, 1) }}%</small>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-4" style="color: var(--d-muted);">No data available</td>
                                </tr>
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
    Chart.defaults.font.family = getComputedStyle(document.body).fontFamily;
    Chart.defaults.color = '#8fa3c4';

    const mcTooltip = {
        backgroundColor: '#0a1730',
        borderColor: 'rgba(255,255,255,.12)',
        borderWidth: 1,
        padding: 10,
        cornerRadius: 8,
        titleColor: '#eaf1ff',
        bodyColor: '#eaf1ff'
    };

    // Orbit Type Chart (Doughnut Chart)
    const orbitData = {!! json_encode($satellites_by_orbit) !!};
    const orbitLabels = orbitData.map(item => item.orbit_type);
    const orbitCounts = orbitData.map(item => item.count);
    const orbitColors = { LEO: '#38bdf8', MEO: '#a78bfa', GEO: '#fbbf24' };
    const orbitFallback = ['#2dd4bf', '#fb7185', '#94a3b8'];

    new Chart(document.getElementById('orbitChart'), {
        type: 'doughnut',
        data: {
            labels: orbitLabels,
            datasets: [{
                data: orbitCounts,
                backgroundColor: orbitLabels.map((lbl, idx) => orbitColors[String(lbl).toUpperCase()] || orbitFallback[idx % orbitFallback.length]),
                borderColor: '#101f3c',
                borderWidth: 3,
                hoverOffset: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '64%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { color: '#eaf1ff', padding: 16 }
                },
                tooltip: mcTooltip
            }
        }
    });

    // Status Chart (Doughnut Chart)
    const statusData = {!! json_encode($satellites_by_status) !!};
    const statusLabels = statusData.map(item => item.status.charAt(0).toUpperCase() + item.status.slice(1));
    const statusCounts = statusData.map(item => item.count);

    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: {
            labels: statusLabels,
            datasets: [{
                data: statusCounts,
                backgroundColor: statusData.map(item => item.status === 'active' ? '#2dd4bf' : '#fb7185'),
                borderColor: '#101f3c',
                borderWidth: 3,
                hoverOffset: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '64%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { color: '#eaf1ff', padding: 16 }
                },
                tooltip: mcTooltip
            }
        }
    });

    // Satellites by Country Chart (Bar Chart)
    const countryData = {!! json_encode($satellites_by_country) !!};
    const countryLabels = countryData.map(item => item.country);
    const countryCounts = countryData.map(item => item.count);

    const countryCtx = document.getElementById('countryChart').getContext('2d');
    const countryGrad = countryCtx.createLinearGradient(0, 0, 0, 300);
    countryGrad.addColorStop(0, '#38bdf8');
    countryGrad.addColorStop(1, '#2f86ff');

    new Chart(countryCtx, {
        type: 'bar',
        data: {
            labels: countryLabels,
            datasets: [{
                label: 'Satellites',
                data: countryCounts,
                backgroundColor: countryGrad,
                borderRadius: 8,
                borderSkipped: false,
                maxBarThickness: 48
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: mcTooltip
            },
            scales: {
                x: {
                    grid: { display: false },
                    border: { display: false }
                },
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1, precision: 0 },
                    grid: { color: 'rgba(255,255,255,.06)' },
                    border: { display: false }
                }
            }
        }
    });

    // Ground Stations by Country Chart (Horizontal Bar)
    const gsCountryData = {!! json_encode($ground_stations_by_country) !!};
    const gsCountryLabels = gsCountryData.map(item => item.country);
    const gsCountryCounts = gsCountryData.map(item => item.count);

    new Chart(document.getElementById('gsCountryChart'), {
        type: 'bar',
        data: {
            labels: gsCountryLabels,
            datasets: [{
                label: 'Ground Stations',
                data: gsCountryCounts,
                backgroundColor: '#fb7185',
                borderRadius: 8,
                borderSkipped: false,
                maxBarThickness: 34
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: mcTooltip
            },
            scales: {
                x: {
                    beginAtZero: true,
                    ticks: { stepSize: 1, precision: 0 },
                    grid: { color: 'rgba(255,255,255,.06)' },
                    border: { display: false }
                },
                y: {
                    grid: { display: false },
                    border: { display: false }
                }
            }
        }
    });

    // Monthly Launches Chart (Line Chart)
    const monthlyData = {!! json_encode($monthly_launches) !!};
    const monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

    let monthlyChartData = new Array(12).fill(0);
    monthlyData.forEach(item => {
        monthlyChartData[item.month - 1] = item.count;
    });

    new Chart(document.getElementById('monthlyChart'), {
        type: 'line',
        data: {
            labels: monthNames,
            datasets: [{
                label: 'Launches',
                data: monthlyChartData,
                borderColor: '#38bdf8',
                backgroundColor: 'rgba(56, 189, 248, 0.14)',
                pointBackgroundColor: '#38bdf8',
                pointBorderColor: '#101f3c',
                pointRadius: 4,
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: mcTooltip
            },
            scales: {
                x: {
                    grid: { display: false },
                    border: { display: false }
                },
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1, precision: 0 },
                    grid: { color: 'rgba(255,255,255,.06)' },
                    border: { display: false }
                }
            }
        }
    });
</script>
@endpush