@extends('layouts.admin')

@section('title', 'Global Live Tracking')
@section('page-title', 'Global Live Tracking')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
    <li class="breadcrumb-item active">Live Tracking</li>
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

        .mc-live-wrap { color: var(--d-ink); }

        /* Telemetry Cards */
        .sat-tele-card {
            background: var(--d-card);
            border: 1px solid var(--d-line);
            border-radius: var(--d-radius);
            position: relative;
            overflow: hidden;
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
            cursor: pointer;
            height: 100%;
        }

        .sat-tele-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3.5px;
            background: var(--sat-color, var(--d-cyan));
            box-shadow: 0 0 14px var(--sat-color, var(--d-cyan));
        }

        .sat-tele-card:hover {
            transform: translateY(-4px);
            border-color: rgba(56, 189, 248, .42);
            box-shadow: 0 12px 26px rgba(2, 6, 23, .45);
        }

        .sat-tele-body {
            padding: 16px 18px;
        }

        .sat-tele-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 4px;
        }

        .sat-tele-title {
            font-size: .96rem;
            font-weight: 700;
            color: var(--d-ink);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .sat-tele-title i {
            color: var(--sat-color, var(--d-cyan));
        }

        .sat-tele-focus-hint {
            font-size: .7rem;
            color: var(--d-muted);
            background: rgba(255, 255, 255, .05);
            padding: 2px 8px;
            border-radius: 999px;
            border: 1px solid var(--d-line);
        }

        .sat-tele-gs {
            font-size: .78rem;
            color: var(--d-muted);
            margin-bottom: 12px;
        }

        .sat-tele-gs strong {
            color: #cbd5e1;
        }

        .tele-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 8px;
            margin-bottom: 10px;
        }

        .tele-metric {
            background: rgba(255, 255, 255, .03);
            border: 1px solid var(--d-line);
            border-radius: 9px;
            padding: 7px 10px;
            font-size: .8rem;
            font-variant-numeric: tabular-nums;
        }

        .tele-metric span {
            color: var(--d-muted);
            margin-right: 4px;
        }

        .tele-metric strong {
            color: var(--d-ink);
        }

        .tele-look-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 6px;
            padding-top: 10px;
            border-top: 1px solid var(--d-line);
            font-size: .78rem;
            font-variant-numeric: tabular-nums;
        }

        .tele-look-item {
            background: rgba(12, 24, 48, .65);
            border: 1px solid var(--d-line);
            border-radius: 8px;
            padding: 6px 8px;
            text-align: center;
        }

        .tele-look-item span {
            display: block;
            font-size: .68rem;
            color: var(--d-muted);
            margin-bottom: 2px;
        }

        .tele-look-item strong {
            color: var(--d-ink);
            font-size: .82rem;
        }

        .tele-meta-foot {
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px solid var(--d-line);
            font-size: .76rem;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .tele-meta-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            color: var(--d-muted);
        }

        .tele-meta-row strong,
        .tele-meta-row .val-text {
            color: var(--d-ink);
            font-weight: 600;
            text-align: right;
            font-variant-numeric: tabular-nums;
        }

        /* Map Panel */
        .mc-map-card {
            background: var(--d-card);
            border: 1px solid var(--d-line);
            border-radius: var(--d-radius);
            overflow: hidden;
        }

        .mc-map-head {
            background: linear-gradient(135deg, rgba(16, 31, 60, 0.98), rgba(10, 23, 48, 0.98));
            border-bottom: 1px solid var(--d-line);
            padding: 14px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        .mc-map-title {
            margin: 0;
            font-size: 1rem;
            font-weight: 600;
            color: var(--d-ink);
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .mc-live-pill {
            font-size: .64rem;
            font-weight: 700;
            letter-spacing: .6px;
            padding: 2px 8px;
            border-radius: 999px;
            background: rgba(251, 113, 133, .18);
            color: #fda4af;
            border: 1px solid rgba(251, 113, 133, .4);
        }

        .mc-map-btn {
            background: rgba(56, 189, 248, .14);
            color: var(--d-cyan);
            border: 1px solid rgba(56, 189, 248, .35);
            border-radius: 9px;
            font-size: .8rem;
            font-weight: 600;
            padding: 6px 12px;
            transition: all .15s ease;
        }

        .mc-map-btn:hover {
            background: rgba(56, 189, 248, .25);
            color: #ffffff;
        }

        .mc-map-btn-ghost {
            background: rgba(255, 255, 255, .07);
            color: var(--d-ink);
            border: 1px solid var(--d-line);
            border-radius: 9px;
            font-size: .8rem;
            font-weight: 500;
            padding: 6px 12px;
            transition: all .15s ease;
        }

        .mc-map-btn-ghost:hover {
            background: rgba(255, 255, 255, .15);
            color: #ffffff;
        }

        /* Dark Dropdown Filter */
        .dropdown-menu-filter {
            padding: 15px;
            background: #0c1830;
            border: 1px solid rgba(56, 189, 248, .28);
            border-radius: 12px;
            color: var(--d-ink);
            box-shadow: 0 14px 30px rgba(2, 6, 23, .6);
        }

        .dropdown-menu-filter .border-bottom {
            border-color: var(--d-line) !important;
        }

        #satellite-checkboxes {
            max-height: 170px;
            overflow-y: auto;
            overflow-x: hidden;
            padding-right: 5px;
        }
        #satellite-checkboxes::-webkit-scrollbar { width: 5px; }
        #satellite-checkboxes::-webkit-scrollbar-track { background: rgba(255, 255, 255, .04); border-radius: 4px; }
        #satellite-checkboxes::-webkit-scrollbar-thumb { background: rgba(56, 189, 248, .35); border-radius: 4px; }
        #satellite-checkboxes::-webkit-scrollbar-thumb:hover { background: rgba(56, 189, 248, .6); }

        #globalSatelliteMap {
            height: 65vh;
            width: 100%;
            z-index: 1;
            background: #091224;
        }
        .leaflet-container img { max-width: none !important; max-height: none !important; }
        .satellite-marker-wrapper {
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            transform: translate(-50%, -22px);
        }

        /* Gambar Ikon Satelit Custom */
        .satellite-img-icon {
            width: 44px;
            height: 44px;
            object-fit: contain;
            transition: transform 0.2s ease;
        }

        /* Gambar Ikon Ground Station Custom */
        .gs-img-icon {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            object-fit: cover;
            object-position: 82% center;
            background-color: #0b101d;
            border: 2px solid #ffffff;
            transition: transform 0.2s ease;
        }

        /* Label Nama Satelit Transparan Tanpa Blok Putih */
        .satellite-label {
            margin-top: 2px;
            background-color: transparent;
            padding: 0 4px;
            border: none;
            font-size: 11px;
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
<div class="mc-live-wrap">
    <div class="row" id="stat-cards-container">
        @foreach($satellites as $sat)
        <div class="col-md-4 col-sm-6 mb-3 stat-card-wrapper" id="wrapper-{{ $sat->id }}">
            <div class="sat-tele-card" id="card-{{ $sat->id }}" style="--sat-color: #38bdf8;" onclick="focusSatellite({{ $sat->id }})" title="Klik untuk mencari satelit di peta">
                <div class="sat-tele-body">
                    <div class="sat-tele-head">
                        <h6 class="sat-tele-title"><i class="fas fa-satellite"></i> {{ $sat->name }}</h6>
                        <span class="sat-tele-focus-hint"><i class="fas fa-crosshairs mr-1"></i>Locate</span>
                    </div>

                    <div class="sat-tele-gs">
                        <i class="fas fa-broadcast-tower mr-1" style="color: var(--d-coral);"></i> GS:
                        <strong>{{ $sat->groundStation ? $sat->groundStation->name : 'Belum Terhubung' }}</strong>
                    </div>

                    <div class="tele-grid">
                        <div class="tele-metric"><span>Lat:</span> <strong id="lat-{{ $sat->id }}">--.----</strong></div>
                        <div class="tele-metric"><span>Lng:</span> <strong id="lng-{{ $sat->id }}">--.----</strong></div>
                        <div class="tele-metric"><span>Alt:</span> <strong style="color: var(--d-teal);" id="alt-{{ $sat->id }}">--</strong> <small style="color: var(--d-muted);">km</small></div>
                        <div class="tele-metric"><span>Spd:</span> <strong style="color: var(--d-cyan);" id="vel-{{ $sat->id }}">--.---</strong> <small style="color: var(--d-muted);">km/s</small></div>
                    </div>

                    <div class="tele-look-grid">
                        <div class="tele-look-item" title="Azimuth">
                            <span>Azimuth</span>
                            <strong><span id="azi-{{ $sat->id }}">--</span>&deg;</strong>
                        </div>
                        <div class="tele-look-item" title="Elevation">
                            <span>Elevation</span>
                            <strong><span id="ele-{{ $sat->id }}">--</span>&deg;</strong>
                        </div>
                        <div class="tele-look-item" title="Range / Jarak">
                            <span>Range</span>
                            <strong style="color: var(--d-cyan);"><span id="rng-{{ $sat->id }}">--</span> <small>km</small></strong>
                        </div>
                    </div>

                    <div class="tele-meta-foot">
                        <div class="tele-meta-row">
                            <span><i class="far fa-clock mr-1"></i>Epoch</span>
                            <span id="epoch-{{ $sat->id }}" class="val-text">Loading...</span>
                        </div>
                        <div class="tele-meta-row">
                            <span><i class="fas fa-calendar-alt mr-1"></i>Prediksi AOS</span>
                            <span id="next-pass-{{ $sat->id }}" class="val-text" style="color: var(--d-cyan);">Menghitung prediksi...</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="mc-map-card mb-3">
        <div class="mc-map-head">
            <h3 class="mc-map-title">
                <i class="fas fa-map-marked-alt" style="color: var(--d-amber);"></i>
                Global Tracking
                <span class="mc-live-pill">REAL-TIME</span>
            </h3>

            <div class="d-flex align-items-center" style="gap: 8px;">
                <div class="dropdown">
                    <button class="btn mc-map-btn dropdown-toggle" type="button" id="filterDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-filter mr-1"></i> Filter
                    </button>
                    <div class="dropdown-menu dropdown-menu-right dropdown-menu-filter" aria-labelledby="filterDropdown" style="width: 280px;" onclick="event.stopPropagation()">
                        <div class="custom-control custom-checkbox mb-3 pb-2 border-bottom">
                            <input class="custom-control-input" type="checkbox" id="checkAll" checked>
                            <label for="checkAll" class="custom-control-label font-weight-bold text-white">Tampilkan Semua</label>
                        </div>
                        <div id="satellite-checkboxes">
                            @foreach($satellites as $sat)
                            <div class="custom-control custom-switch mb-2">
                                <input type="checkbox" class="custom-control-input sat-checkbox" id="chk-{{ $sat->id }}" value="{{ $sat->id }}" checked>
                                <label class="custom-control-label" style="cursor: pointer; color: #cbd5e1;" for="chk-{{ $sat->id }}">
                                    {{ $sat->name }}
                                </label>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <button class="btn mc-map-btn-ghost" onclick="resetMapView()">
                    <i class="fas fa-sync-alt mr-1"></i> Reset View
                </button>
            </div>
        </div>
        <div class="card-body p-0">
            <div id="globalSatelliteMap"></div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/satellite.js/4.0.0/satellite.min.js"></script>

    <script>
        let map;
        let trackers = {};

        document.addEventListener('DOMContentLoaded', function () {

            var bounds = [[-90, -Infinity], [90, Infinity]];
            map = L.map('globalSatelliteMap', {
                minZoom: 1, maxBounds: bounds, maxBoundsViscosity: 1.0,
                worldCopyJump: true, center: [0, 0], zoom: 2, zoomSnap: 0.5, zoomDelta: 0.5
            });

            L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                attribution: 'Tiles &copy; Esri'
            }).addTo(map);

            L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Reference/World_Boundaries_and_Places/MapServer/tile/{z}/{y}/{x}')
            .addTo(map);

            const satellites = @json($satellites);
            const satMarkerImgUrl = "{{ asset('images/satellite-marker.png') }}";
            const gsDefaultMarkerImgUrl = "{{ asset('images/ground-station-marker.png') }}";
            const storageBaseUrl = "{{ asset('storage') }}";
            const colors = ['#ff3333', '#00ff00', '#3366ff', '#ffff00', '#ff00ff', '#00ffff'];

            function parseTLEEpoch(tleLine1) {
                try {
                    let yearPart = tleLine1.substring(18, 20);
                    let dayPart = tleLine1.substring(20, 32);
                    let year = parseInt(yearPart, 10);
                    let days = parseFloat(dayPart);
                    year = (year < 57) ? year + 2000 : year + 1900;
                    let date = new Date(Date.UTC(year, 0, 1));
                    date.setUTCMilliseconds((days - 1) * 24 * 60 * 60 * 1000);
                    return date.toISOString().replace('T', ' ').substring(0, 23) + ' UTC';
                } catch (e) {
                    return "Invalid TLE Data";
                }
            }

            let gsSatellitesMap = {};
            satellites.forEach(s => {
                if (s.ground_station) {
                    let gsId = s.ground_station.id;
                    if (!gsSatellitesMap[gsId]) gsSatellitesMap[gsId] = [];
                    gsSatellitesMap[gsId].push(s.name);
                }
            });

            satellites.forEach((sat, index) => {
                let color = colors[index % colors.length];
                document.getElementById('card-' + sat.id).style.setProperty('--sat-color', color);
                document.getElementById(`epoch-${sat.id}`).innerText = parseTLEEpoch(sat.tle_line1);

                let customIcon = L.divIcon({
                    className: 'custom-icon',
                    html: `
                        <div class="satellite-marker-wrapper">
                            <img src="${satMarkerImgUrl}"
                                 alt="${sat.name}"
                                 class="satellite-img-icon"
                                 style="filter: drop-shadow(0 0 6px ${color}) drop-shadow(0 2px 4px rgba(0,0,0,0.85));">
                            <div class="satellite-label" style="text-decoration: underline; text-decoration-color: ${color}; text-decoration-thickness: 2px;">${sat.name}</div>
                        </div>
                    `,
                    iconSize: [0, 0], iconAnchor: [0, 0]
                });

                let satPopupContent = `
                    <div style="min-width: 165px; font-family: Arial, sans-serif;">
                        <h6 class="mb-2 pb-2 border-bottom text-dark font-weight-bold" style="font-size: 14px;">
                            <i class="fas fa-satellite mr-1" style="color: ${color};"></i> ${sat.name}
                        </h6>
                        <div class="text-dark" style="font-size: 12px; line-height: 1.5;">
                            <span class="text-muted">Stasiun Pengendali (GS):</span><br>
                            <span class="font-weight-bold text-primary">${sat.ground_station ? sat.ground_station.name : 'Belum Terhubung'}</span>
                        </div>
                    </div>
                `;

                trackers[sat.id] = {
                    marker: L.marker([0, 0], {icon: customIcon, zIndexOffset: 1000}).bindPopup(satPopupContent).addTo(map),
                    line: L.polyline([], {color: color, weight: 2, opacity: 0.6}).addTo(map),
                    footprint: L.circle([0, 0], {
                        color: color, weight: 1, fillColor: '#ffffff', fillOpacity: 0.15, dashArray: '5, 5'
                    }).addTo(map),
                    satrec: satellite.twoline2satrec(sat.tle_line1, sat.tle_line2)
                };

                if (sat.ground_station) {
                    const hasCustomGsImage = Boolean(sat.ground_station.image);
                    const gsImgSrc = hasCustomGsImage
                        ? `${storageBaseUrl}/${sat.ground_station.image}`
                        : gsDefaultMarkerImgUrl;
                    const gsImgStyle = hasCustomGsImage
                        ? `border-color: ${color}; object-position: center; filter: drop-shadow(0 0 5px ${color});`
                        : `border-color: ${color}; filter: drop-shadow(0 0 5px ${color});`;

                    let gsIcon = L.divIcon({
                        className: 'custom-icon',
                        html: `
                            <div class="satellite-marker-wrapper">
                                <img src="${gsImgSrc}"
                                     alt="GS: ${sat.ground_station.name}"
                                     class="gs-img-icon"
                                     style="${gsImgStyle}">
                                <div class="satellite-label" style="font-size: 9px; color: #ffeb3b; text-decoration: underline; text-decoration-color: ${color}; text-decoration-thickness: 1.5px;">
                                    GS: ${sat.ground_station.name}
                                </div>
                            </div>
                        `,
                        iconSize: [0, 0],
                        iconAnchor: [0, 0]
                    });

                    let trackedSatsList = gsSatellitesMap[sat.ground_station.id]
                        .map(name => `<i class="fas fa-check-circle text-success mr-1"></i> ${name}`)
                        .join('<br>');

                    let gsPopupContent = `
                        <div style="min-width: 185px; font-family: Arial, sans-serif;">
                            <div class="mb-2 text-center">
                                <img src="${gsImgSrc}"
                                     alt="${sat.ground_station.name}"
                                     style="width: 100%; max-height: 100px; object-fit: cover; ${hasCustomGsImage ? 'object-position: center;' : 'object-position: 82% center; background:#0b101d;'} border-radius: 4px;">
                            </div>
                            <h6 class="mb-2 pb-2 border-bottom text-dark font-weight-bold" style="font-size: 13px;">
                                <i class="fas fa-broadcast-tower text-secondary mr-1"></i> GS: ${sat.ground_station.name}
                            </h6>
                            <div class="text-dark" style="font-size: 12px; line-height: 1.6;">
                                <span class="text-muted border-bottom d-inline-block mb-1">Daftar Satelit Terlacak:</span><br>
                                <span class="font-weight-bold">${trackedSatsList}</span>
                            </div>
                        </div>
                    `;

                    trackers[sat.id].gsMarker = L.marker([sat.ground_station.latitude, sat.ground_station.longitude], {
                        icon: gsIcon,
                        title: sat.ground_station.name,
                        zIndexOffset: -1000
                    }).bindPopup(gsPopupContent).addTo(map);

                    trackers[sat.id].losLine = L.polyline([], {
                        color: color, weight: 1.5, dashArray: '5, 5', opacity: 0.8
                    }).addTo(map);
                }
            });

            function toggleSatellite(id, isVisible) {
                if (isVisible) {
                    trackers[id].marker.addTo(map);
                    trackers[id].line.addTo(map);
                    trackers[id].footprint.addTo(map);
                    if(trackers[id].gsMarker) trackers[id].gsMarker.addTo(map);
                    if(trackers[id].losLine) trackers[id].losLine.addTo(map);
                    document.getElementById('wrapper-' + id).style.display = 'block';
                } else {
                    map.removeLayer(trackers[id].marker);
                    map.removeLayer(trackers[id].line);
                    map.removeLayer(trackers[id].footprint);
                    if(trackers[id].gsMarker) map.removeLayer(trackers[id].gsMarker);
                    if(trackers[id].losLine) map.removeLayer(trackers[id].losLine);
                    document.getElementById('wrapper-' + id).style.display = 'none';
                }
            }

            document.getElementById('checkAll').addEventListener('change', function(e) {
                let isChecked = e.target.checked;
                document.querySelectorAll('.sat-checkbox').forEach(cb => {
                    cb.checked = isChecked;
                    toggleSatellite(cb.value, isChecked);
                });
            });

            document.querySelectorAll('.sat-checkbox').forEach(cb => {
                cb.addEventListener('change', function(e) {
                    toggleSatellite(e.target.value, e.target.checked);
                    let total = document.querySelectorAll('.sat-checkbox').length;
                    let checked = document.querySelectorAll('.sat-checkbox:checked').length;
                    document.getElementById('checkAll').checked = (total === checked);
                });
            });

            function updatePositions() {
                const now = new Date();

                satellites.forEach(sat => {
                    if (!document.getElementById('chk-' + sat.id).checked) return;

                    const satrec = trackers[sat.id].satrec;
                    const positionAndVelocity = satellite.propagate(satrec, now);
                    const gmst = satellite.gstime(now);

                    if (positionAndVelocity.position && positionAndVelocity.velocity) {
                        const positionGd = satellite.eciToGeodetic(positionAndVelocity.position, gmst);
                        const lat = satellite.degreesLat(positionGd.latitude);
                        const lng = satellite.degreesLong(positionGd.longitude);
                        const alt = positionGd.height;

                        const v = positionAndVelocity.velocity;
                        const speed = Math.sqrt(Math.pow(v.x, 2) + Math.pow(v.y, 2) + Math.pow(v.z, 2));

                        document.getElementById(`lat-${sat.id}`).innerText = lat.toFixed(3) + '°';
                        document.getElementById(`lng-${sat.id}`).innerText = lng.toFixed(3) + '°';
                        document.getElementById(`alt-${sat.id}`).innerText = alt.toFixed(0);
                        document.getElementById(`vel-${sat.id}`).innerText = speed.toFixed(3);

                        if (sat.ground_station) {
                            const observerGd = {
                                longitude: satellite.degreesToRadians(sat.ground_station.longitude),
                                latitude: satellite.degreesToRadians(sat.ground_station.latitude),
                                height: sat.ground_station.altitude / 1000
                            };

                            const positionEcf = satellite.eciToEcf(positionAndVelocity.position, gmst);
                            const lookAngles = satellite.ecfToLookAngles(observerGd, positionEcf);

                            const azimuth = satellite.radiansToDegrees(lookAngles.azimuth);
                            const elevation = satellite.radiansToDegrees(lookAngles.elevation);
                            const rangeSat = lookAngles.rangeSat;

                            document.getElementById(`azi-${sat.id}`).innerText = azimuth.toFixed(1);
                            document.getElementById(`ele-${sat.id}`).innerText = elevation.toFixed(1);
                            document.getElementById(`rng-${sat.id}`).innerText = rangeSat.toFixed(0);

                            const eleElement = document.getElementById(`ele-${sat.id}`);
                            if (elevation < 0) {
                                eleElement.style.color = '#fb7185';
                                trackers[sat.id].losLine.setLatLngs([]);
                            } else {
                                eleElement.style.color = '#2dd4bf';
                                trackers[sat.id].losLine.setLatLngs([
                                    [sat.ground_station.latitude, sat.ground_station.longitude],
                                    [lat, lng]
                                ]);
                            }
                        } else {
                            document.getElementById(`azi-${sat.id}`).innerText = "N/A";
                            document.getElementById(`ele-${sat.id}`).innerText = "N/A";
                            document.getElementById(`rng-${sat.id}`).innerText = "N/A";
                        }

                        trackers[sat.id].marker.setLatLng([lat, lng]);

                        const earthRadius = 6371;
                        let footprintRadiusKm = Math.acos(earthRadius / (earthRadius + alt)) * earthRadius;
                        trackers[sat.id].footprint.setLatLng([lat, lng]);
                        trackers[sat.id].footprint.setRadius(footprintRadiusKm * 1000);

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

                                if (lastLng !== null && Math.abs(pLng - lastLng) > 90) {
                                    pathSegments.push(currentSegment);
                                    currentSegment = [];
                                }

                                currentSegment.push([pLat, pLng]);
                                lastLng = pLng;
                            }
                        }
                        if (currentSegment.length > 0) pathSegments.push(currentSegment);
                        trackers[sat.id].line.setLatLngs(pathSegments);
                    }
                });
            }

            function calculateNextPasses() {
                const now = new Date();

                satellites.forEach(sat => {
                    const nextPassEl = document.getElementById(`next-pass-${sat.id}`);
                    if (!sat.ground_station) {
                        nextPassEl.innerText = "N/A (Pilih Ground Station)";
                        nextPassEl.style.color = "#8fa3c4";
                        return;
                    }

                    const satrec = trackers[sat.id].satrec;
                    const observerGd = {
                        longitude: satellite.degreesToRadians(sat.ground_station.longitude),
                        latitude: satellite.degreesToRadians(sat.ground_station.latitude),
                        height: sat.ground_station.altitude / 1000
                    };

                    let nextPassTime = null;
                    let isCurrentlyPassing = false;

                    const currentPos = satellite.propagate(satrec, now);
                    if (currentPos.position) {
                        const currentEcf = satellite.eciToEcf(currentPos.position, satellite.gstime(now));
                        const currentLook = satellite.ecfToLookAngles(observerGd, currentEcf);
                        if (currentLook.elevation > 0) {
                            isCurrentlyPassing = true;
                        }
                    }

                    if (isCurrentlyPassing) {
                        nextPassEl.innerText = "Sinyal Terakuisisi (AOS)!";
                        nextPassEl.style.color = "#2dd4bf";
                        return;
                    }

                    for (let i = 1; i <= 1440; i++) {
                        let futureTime = new Date(now.getTime() + i * 60000);
                        let futurePos = satellite.propagate(satrec, futureTime);

                        if (futurePos.position) {
                            let futureEcf = satellite.eciToEcf(futurePos.position, satellite.gstime(futureTime));
                            let futureLook = satellite.ecfToLookAngles(observerGd, futureEcf);

                            if (futureLook.elevation > 0) {
                                nextPassTime = futureTime;
                                break;
                            }
                        }
                    }

                    if (nextPassTime) {
                        const timeString = nextPassTime.toLocaleString('id-ID', {
                            day: '2-digit', month: 'short', hour: '2-digit', minute: '2-digit'
                        });
                        nextPassEl.innerText = timeString + " WIB";
                        nextPassEl.style.color = "#38bdf8";
                    } else {
                        nextPassEl.innerText = "Tidak melintas 24 jam ke depan";
                        nextPassEl.style.color = "#fb7185";
                    }
                });
            }

            calculateNextPasses();

            updatePositions();
            setInterval(updatePositions, 3000);
            setTimeout(() => map.invalidateSize(), 500);
        });

        function resetMapView() {
            if(map) { map.setView([0, 0], 1); }
        }

        function focusSatellite(id) {
            if (map && trackers[id]) {
                let pos = trackers[id].marker.getLatLng();
                if (pos.lat !== 0 && pos.lng !== 0) {
                    map.flyTo(pos, 4, {
                        animate: true,
                        duration: 1.5
                    });
                }
            }
        }
    </script>
@endpush