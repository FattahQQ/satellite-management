@extends('layouts.admin')

@section('title', 'Satellite Details')
@section('page-title', 'Satellite Details')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
    <li class="breadcrumb-item"><a href="{{ route('satellites.index') }}">Satellites</a></li>
    <li class="breadcrumb-item active">{{ $satellite->name }}</li>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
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

        .mc-detail-wrap { color: var(--d-ink); }

        .mc-card {
            background: var(--d-card);
            border: 1px solid var(--d-line);
            border-radius: var(--d-radius);
            overflow: hidden;
        }

        .mc-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 18px;
            border-bottom: 1px solid var(--d-line);
            background: linear-gradient(135deg, rgba(16, 31, 60, 0.96), rgba(12, 24, 48, 0.96));
        }

        .mc-title {
            margin: 0;
            font-size: .96rem;
            font-weight: 600;
            color: var(--d-ink);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .mc-img-box {
            min-height: 230px;
            padding: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--d-bg2);
        }

        .mc-sat-img {
            max-height: 215px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid rgba(56, 189, 248, .28);
            box-shadow: 0 8px 20px rgba(2, 6, 23, .45);
        }

        .mc-no-img {
            color: var(--d-muted);
            text-align: center;
        }

        .mc-no-img i {
            color: rgba(143, 163, 196, .45);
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

        .mc-table {
            width: 100%;
            margin: 0;
            border-collapse: collapse;
        }

        .mc-table tr {
            border-bottom: 1px solid var(--d-line);
            transition: background .15s ease;
        }

        .mc-table tr:last-child {
            border-bottom: 0;
        }

        .mc-table tr:hover {
            background: rgba(255, 255, 255, .025);
        }

        .mc-table th {
            width: 38%;
            padding: 12px 14px 12px 18px;
            font-size: .82rem;
            font-weight: 600;
            color: var(--d-muted);
            vertical-align: top;
        }

        .mc-table td {
            padding: 12px 18px 12px 10px;
            font-size: .85rem;
            color: var(--d-ink);
            vertical-align: top;
            word-break: break-word;
        }

        .mc-badge-orbit {
            background: rgba(56, 189, 248, .15);
            color: var(--d-cyan);
            border: 1px solid rgba(56, 189, 248, .35);
            border-radius: 6px;
            padding: 3px 9px;
            font-size: .75rem;
            font-weight: 700;
        }

        .mc-badge-active {
            background: rgba(45, 212, 191, .15);
            color: var(--d-teal);
            border: 1px solid rgba(45, 212, 191, .35);
            border-radius: 6px;
            padding: 3px 9px;
            font-size: .75rem;
            font-weight: 700;
        }

        .mc-badge-inactive {
            background: rgba(251, 113, 133, .16);
            color: var(--d-coral);
            border: 1px solid rgba(251, 113, 133, .35);
            border-radius: 6px;
            padding: 3px 9px;
            font-size: .75rem;
            font-weight: 700;
        }

        .mc-tle-box {
            background: var(--d-bg2);
            border: 1px solid var(--d-line);
            border-radius: 8px;
            padding: 8px 10px;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: .75rem;
            color: #cbd5e1;
            line-height: 1.55;
        }

        .mc-kpi-card {
            background: var(--d-card);
            border: 1px solid var(--d-line);
            border-radius: 12px;
            padding: 13px 15px;
            display: flex;
            align-items: center;
            gap: 13px;
            margin-bottom: 16px;
        }

        .mc-kpi-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        .mc-kpi-icon.lat {
            background: rgba(56, 189, 248, .15);
            color: var(--d-cyan);
            border: 1px solid rgba(56, 189, 248, .3);
        }

        .mc-kpi-icon.lng {
            background: rgba(45, 212, 191, .15);
            color: var(--d-teal);
            border: 1px solid rgba(45, 212, 191, .3);
        }

        .mc-kpi-icon.alt {
            background: rgba(251, 191, 36, .15);
            color: var(--d-amber);
            border: 1px solid rgba(251, 191, 36, .3);
        }

        .mc-kpi-label {
            display: block;
            font-size: .76rem;
            color: var(--d-muted);
            font-weight: 500;
        }

        .mc-kpi-val {
            display: block;
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--d-ink);
            margin-top: 2px;
        }

        .mc-btn-recenter {
            background: rgba(255, 255, 255, .07);
            color: var(--d-ink);
            border: 1px solid var(--d-line);
            border-radius: 8px;
            padding: 5px 11px;
            font-size: .78rem;
            font-weight: 600;
            transition: all .15s ease;
        }

        .mc-btn-recenter:hover {
            background: rgba(56, 189, 248, .18);
            border-color: rgba(56, 189, 248, .38);
            color: #ffffff;
        }

        #satelliteMap {
            width: 100%;
            z-index: 1;
            border-radius: 0 0 var(--d-radius) var(--d-radius);
            background: #0b101d;
        }

        /* Mencegah konflik CSS gambar AdminLTE */
        .leaflet-container img {
            max-width: none !important;
            max-height: none !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        /* Wrapper Marker */
        .satellite-marker-wrapper {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            transform: translate(-50%, -22px);
        }

        /* Gambar Ikon Satelit Custom */
        .satellite-img-icon {
            width: 44px;
            height: 44px;
            object-fit: contain;
            filter: drop-shadow(0 0 6px #ff3333) drop-shadow(0 2px 4px rgba(0, 0, 0, 0.85));
            transition: transform 0.2s ease;
        }

        /* Nama Satelit Transparan dengan Outline Hitam */
        .satellite-label {
            margin-top: 2px;
            background-color: transparent;
            padding: 0 4px;
            border: none;
            font-size: 12px;
            font-weight: 700;
            color: #ffffff;
            text-shadow:
                -1px -1px 0 #000,
                 1px -1px 0 #000,
                -1px  1px 0 #000,
                 1px  1px 0 #000,
                 0px  2px 4px rgba(0, 0, 0, 0.95);
            white-space: nowrap;
            pointer-events: none;
        }
    </style>
@endpush

@section('content')
<div class="mc-detail-wrap">
    <div class="row">
        <div class="col-md-4 d-flex flex-column">
            <div class="mc-card mb-3">
                <div class="mc-head">
                    <h3 class="mc-title"><i class="fas fa-image" style="color: var(--d-cyan);"></i> Satellite Image</h3>
                </div>
                <div class="mc-img-box">
                    @if($satellite->image)
                        <img src="{{ asset('storage/' . $satellite->image) }}" alt="{{ $satellite->name }}" class="img-fluid mc-sat-img">
                    @else
                        <div class="mc-no-img">
                            <i class="fas fa-satellite fa-4x"></i>
                            <p class="mt-3 mb-0 small">No image available</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="mc-card flex-grow-1 mb-3">
                <div class="mc-head">
                    <h3 class="mc-title"><i class="fas fa-info-circle" style="color: var(--d-teal);"></i> Information</h3>
                    @if(auth()->user()->role === 'admin')
                        <div>
                            <a href="{{ route('satellites.edit', $satellite) }}" class="mc-btn-edit"><i class="fas fa-edit mr-1"></i> Edit</a>
                        </div>
                    @endif
                </div>
                <div class="p-0">
                    <table class="mc-table">
                        <tr><th>Name:</th><td>{{ $satellite->name }}</td></tr>
                        <tr><th>Country:</th><td>{{ $satellite->country }}</td></tr>
                        <tr><th>Launch Date:</th><td>{{ $satellite->launch_date->format('d M Y') }}</td></tr>
                        <tr><th>Orbit Type:</th><td><span class="mc-badge-orbit">{{ $satellite->orbit_type }}</span></td></tr>
                        <tr><th>Status:</th>
                            <td>
                                @if($satellite->status == 'active')
                                    <span class="mc-badge-active">Active</span>
                                @else
                                    <span class="mc-badge-inactive">Inactive</span>
                                @endif
                            </td>
                        </tr>
                        <tr><th>Ground Station:</th>
                            <td>
                                @if($satellite->groundStation)
                                    {{ $satellite->groundStation->name }}
                                @else
                                    <span style="color: var(--d-muted); font-style: italic;">Not assigned</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>TLE Data:</th>
                            <td>
                                @if($satellite->tle_line1 && $satellite->tle_line2)
                                    <div class="mc-tle-box">
                                        <div class="mb-1">{{ $satellite->tle_line1 }}</div>
                                        <div>{{ $satellite->tle_line2 }}</div>
                                    </div>
                                    <small class="d-block mt-2" style="color: var(--d-muted); font-size: .74rem;">
                                        <i class="fas fa-info-circle mr-1"></i> Format standar SGP4
                                    </small>
                                @else
                                    <span style="color: var(--d-muted); font-style: italic;">Data TLE belum tersedia</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-8 d-flex flex-column">
            <div class="row">
                <div class="col-md-4 col-sm-6 col-12">
                    <div class="mc-kpi-card">
                        <span class="mc-kpi-icon lat"><i class="fas fa-arrows-alt-v"></i></span>
                        <div>
                            <span class="mc-kpi-label">Latitude</span>
                            <span class="mc-kpi-val" id="liveLat">--.----</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6 col-12">
                    <div class="mc-kpi-card">
                        <span class="mc-kpi-icon lng"><i class="fas fa-arrows-alt-h"></i></span>
                        <div>
                            <span class="mc-kpi-label">Longitude</span>
                            <span class="mc-kpi-val" id="liveLng">--.----</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6 col-12">
                    <div class="mc-kpi-card">
                        <span class="mc-kpi-icon alt"><i class="fas fa-layer-group"></i></span>
                        <div>
                            <span class="mc-kpi-label">Altitude</span>
                            <span class="mc-kpi-val"><span id="liveAlt">---.--</span> km</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mc-card flex-grow-1 d-flex flex-column mb-3">
                <div class="mc-head">
                    <h3 class="mc-title"><i class="fas fa-map-marked-alt" style="color: var(--d-amber);"></i> Live Orbit Tracker</h3>
                    <div>
                        <button type="button" class="mc-btn-recenter" onclick="recenterMap()">
                            <i class="fas fa-crosshairs mr-1"></i> Recenter
                        </button>
                    </div>
                </div>
                <div class="p-0 d-flex flex-column flex-grow-1">
                    <div id="satelliteMap" class="flex-grow-1" style="min-height: 400px;"></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/satellite.js/4.0.0/satellite.min.js"></script>
    <script>
        let map;
        let lastKnownPos = [0, 0];

        document.addEventListener('DOMContentLoaded', function () {

            var bounds = [[-90, -Infinity], [90, Infinity]];
            map = L.map('satelliteMap', {
                minZoom: 1.5,
                maxBounds: bounds,
                maxBoundsViscosity: 1.0,
                worldCopyJump: true,
                zoomSnap: 0.5,
                zoomDelta: 0.5
            }).setView([0, 0], 2.5);

            L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                attribution: 'Tiles &copy; Esri', maxZoom: 18
            }).addTo(map);

            L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Reference/World_Boundaries_and_Places/MapServer/tile/{z}/{y}/{x}', {
                maxZoom: 18
            }).addTo(map);

            var satName = "{{ $satellite->name }}";
            var tle1 = "{{ $satellite->tle_line1 }}";
            var tle2 = "{{ $satellite->tle_line2 }}";
            var satMarkerImgUrl = "{{ asset('images/satellite-marker.png') }}";

            var customIcon = L.divIcon({
                className: 'custom-satellite-icon',
                html: `
                    <div class="satellite-marker-wrapper">
                        <img src="${satMarkerImgUrl}" alt="${satName}" class="satellite-img-icon">
                        <div class="satellite-label" style="text-decoration: underline; text-decoration-color: #ff3333; text-decoration-thickness: 2px;">${satName}</div>
                    </div>
                `,
                iconSize: [0, 0], iconAnchor: [0, 0]
            });

            var satMarker = L.marker([0, 0], {icon: customIcon}).addTo(map);
            var orbitLine = L.polyline([], {color: '#ff3333', weight: 2, opacity: 0.8}).addTo(map);

            let isFirstLoad = true;
            var satrec = satellite.twoline2satrec(tle1, tle2);

            function updateLiveTelemetry() {
                const now = new Date();
                const positionAndVelocity = satellite.propagate(satrec, now);
                const gmst = satellite.gstime(now);

                if (positionAndVelocity.position) {
                    const positionGd = satellite.eciToGeodetic(positionAndVelocity.position, gmst);

                    const lat = satellite.degreesLat(positionGd.latitude);
                    const lng = satellite.degreesLong(positionGd.longitude);
                    const alt = positionGd.height;

                    lastKnownPos = [lat, lng];

                    document.getElementById('liveLat').innerText = lat.toFixed(4) + '°';
                    document.getElementById('liveLng').innerText = lng.toFixed(4) + '°';
                    document.getElementById('liveAlt').innerText = alt.toFixed(2);

                    const newLatLng = new L.LatLng(lat, lng);
                    satMarker.setLatLng(newLatLng);

                    let pathSegments = [];
                    let currentSegment = [];
                    let lastLng = null;

                    for (let i = -45; i <= 45; i += 1) {
                        let calcTime = new Date(now.getTime() + i * 60000);
                        let calcPV = satellite.propagate(satrec, calcTime);

                        if (calcPV.position) {
                            let calcGd = satellite.eciToGeodetic(calcPV.position, satellite.gstime(calcTime));
                            let pLat = satellite.degreesLat(calcGd.latitude);
                            let pLng = satellite.degreesLong(calcGd.longitude);

                            if (lastLng !== null && Math.abs(pLng - lastLng) > 180) {
                                pathSegments.push(currentSegment);
                                currentSegment = [];
                            }

                            currentSegment.push([pLat, pLng]);
                            lastLng = pLng;
                        }
                    }
                    if (currentSegment.length > 0) pathSegments.push(currentSegment);

                    orbitLine.setLatLngs(pathSegments);

                    if (isFirstLoad) {
                        map.panTo(newLatLng, { animate: true, duration: 1.5 });
                        isFirstLoad = false;
                    }
                }
            }

            updateLiveTelemetry();
            setInterval(updateLiveTelemetry, 1000);

            setTimeout(function() { map.invalidateSize(); }, 500);

            window.addEventListener('resize', function() {
                map.invalidateSize();
            });
        });

        function recenterMap() {
            if (map && lastKnownPos[0] !== 0) {
                map.panTo(lastKnownPos, { animate: true, duration: 1 });
            }
        }
    </script>
@endpush