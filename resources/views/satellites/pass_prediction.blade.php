@extends('layouts.admin')

@section('title', 'Satellite Pass Prediction')
@section('page-title', 'Satellite Pass Prediction (AOS / TCA / LOS)')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
    <li class="breadcrumb-item active">Pass Prediction</li>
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

    .mc-pass-wrap { color: var(--d-ink); }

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
        padding: 16px 20px;
        border-bottom: 1px solid var(--d-line);
        background: linear-gradient(135deg, rgba(16, 31, 60, 0.96), rgba(12, 24, 48, 0.96));
    }

    .mc-title {
        margin: 0;
        font-size: 1rem;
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

    .mc-label {
        font-size: .78rem;
        font-weight: 600;
        color: var(--d-muted);
        margin-bottom: 6px;
        display: block;
    }

    .mc-control {
        background-color: var(--d-bg2) !important;
        border: 1px solid rgba(255, 255, 255, .12) !important;
        color: var(--d-ink) !important;
        border-radius: 9px !important;
        font-size: .86rem;
        height: 40px;
    }

    .mc-control:focus {
        border-color: var(--d-cyan) !important;
        box-shadow: 0 0 0 3px rgba(56, 189, 248, .16) !important;
    }

    .mc-control option {
        background-color: #0c1830;
        color: #eaf1ff;
    }

    .mc-btn-calc {
        background: var(--d-blue);
        color: #ffffff;
        border: 1px solid rgba(56, 189, 248, .35);
        border-radius: 9px;
        height: 40px;
        font-size: .86rem;
        font-weight: 600;
        box-shadow: 0 4px 14px rgba(47, 134, 255, .32);
        transition: all .16s ease;
    }

    .mc-btn-calc:hover {
        background: #4b99ff;
        color: #ffffff;
    }

    .mc-btn-csv {
        background: rgba(45, 212, 191, .14);
        color: #5eead4;
        border: 1px solid rgba(45, 212, 191, .38);
        border-radius: 9px;
        padding: 6px 13px;
        font-size: .8rem;
        font-weight: 600;
        transition: all .15s ease;
    }

    .mc-btn-csv:hover:not(:disabled) {
        background: rgba(45, 212, 191, .24);
        color: #ffffff;
    }

    .mc-btn-csv:disabled {
        opacity: .45;
        cursor: not-allowed;
    }

    /* Table */
    .pass-table {
        width: 100%;
        margin: 0;
        border-collapse: collapse;
        color: var(--d-ink);
        font-variant-numeric: tabular-nums;
    }

    .pass-table th {
        padding: 12px 16px;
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

    .pass-table td {
        padding: 13px 16px;
        border-bottom: 1px solid var(--d-line);
        vertical-align: middle;
        font-size: .86rem;
        white-space: nowrap;
    }

    .pass-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .pass-table tbody tr:hover {
        background: rgba(56, 189, 248, .05);
    }

    .pill-qual {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 999px;
        font-size: .73rem;
        font-weight: 600;
    }

    .qual-opt {
        background: rgba(45, 212, 191, .16);
        color: #5eead4;
    }

    .qual-mid {
        background: rgba(56, 189, 248, .16);
        color: #7dd3fc;
    }

    .qual-low {
        background: rgba(148, 163, 184, .16);
        color: #cbd5e1;
    }

    .pass-empty {
        padding: 28px 18px;
        text-align: center;
        color: var(--d-muted);
    }

    .pass-warn {
        padding: 28px 18px;
        text-align: center;
        color: #fcd34d;
    }
</style>
@endpush

@section('content')
<div class="mc-pass-wrap">
    <div class="row">
        <!-- Panel Filter Parameter -->
        <div class="col-md-12">
            <div class="mc-card">
                <div class="mc-head">
                    <h3 class="mc-title"><i class="fas fa-sliders-h"></i> Parameter Prediksi Lintasan</h3>
                </div>
                <div class="mc-body">
                    <form id="predictionForm">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group mb-md-0">
                                    <label for="satellite_id" class="mc-label">Pilih Satelit (Aktif & TLE Valid)</label>
                                    <select id="satellite_id" class="form-control mc-control" required>
                                        @foreach($satellites as $sat)
                                            <option value="{{ $sat->id }}"
                                                data-name="{{ $sat->name }}"
                                                data-norad="{{ $sat->norad_id }}"
                                                data-tle1="{{ $sat->tle_line1 }}"
                                                data-tle2="{{ $sat->tle_line2 }}"
                                                data-gs="{{ $sat->ground_station_id }}">
                                                {{ $sat->name }} ({{ $sat->norad_id ?? 'No NORAD' }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group mb-md-0">
                                    <label for="ground_station_id" class="mc-label">Pilih Stasiun Bumi</label>
                                    <select id="ground_station_id" class="form-control mc-control" required>
                                        @foreach($groundStations as $gs)
                                            <option value="{{ $gs->id }}"
                                                data-name="{{ $gs->name }}"
                                                data-lat="{{ $gs->latitude }}"
                                                data-lon="{{ $gs->longitude }}"
                                                data-alt="{{ $gs->altitude ?? 0 }}">
                                                {{ $gs->name }} ({{ $gs->location }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group mb-md-0">
                                    <label for="duration_hours" class="mc-label">Rentang Prediksi</label>
                                    <select id="duration_hours" class="form-control mc-control">
                                        <option value="12">12 Jam ke Depan</option>
                                        <option value="24" selected>24 Jam ke Depan</option>
                                        <option value="48">48 Jam (2 Hari)</option>
                                        <option value="72">72 Jam (3 Hari)</option>
                                        <option value="168">168 Jam (7 Hari)</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group mb-md-0">
                                    <label for="min_elevation" class="mc-label">Min. Elevasi (&deg;)</label>
                                    <input type="number" id="min_elevation" class="form-control mc-control" value="10" min="0" max="85" step="1" required>
                                </div>
                            </div>

                            <div class="col-md-2 d-flex align-items-end">
                                <div class="form-group w-100 mb-0">
                                    <button type="submit" class="btn mc-btn-calc btn-block">
                                        <i class="fas fa-calculator mr-1"></i> Hitung Jadwal
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Tabel Hasil Prediksi -->
        <div class="col-md-12">
            <div class="mc-card">
                <div class="mc-head">
                    <h3 class="mc-title"><i class="fas fa-list-alt"></i> Jadwal Lintasan Satelit (<span id="timezoneLabel" style="color: var(--d-cyan);">WIB / UTC+7</span>)</h3>
                    <div>
                        <button type="button" id="btnExportCsv" class="btn mc-btn-csv" disabled>
                            <i class="fas fa-file-csv mr-1"></i> Export CSV
                        </button>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="pass-table" id="predictionTable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Waktu AOS (Mulai)</th>
                                <th>Azimuth AOS</th>
                                <th>Waktu TCA (Puncak)</th>
                                <th>Max Elevasi</th>
                                <th>Waktu LOS (Selesai)</th>
                                <th>Azimuth LOS</th>
                                <th>Durasi</th>
                                <th>Kualitas Sinyal</th>
                            </tr>
                        </thead>
                        <tbody id="predictionBody">
                            <tr>
                                <td colspan="9" class="pass-empty">
                                    Pilih satelit dan stasiun bumi, lalu klik <b>Hitung Jadwal</b> untuk menampilkan prediksi lintasan.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/satellite.js/5.0.0/satellite.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const satSelect = document.getElementById('satellite_id');
    const gsSelect = document.getElementById('ground_station_id');
    const form = document.getElementById('predictionForm');
    const tbody = document.getElementById('predictionBody');
    const btnExport = document.getElementById('btnExportCsv');
    let currentPasses = [];

    // Otomatis pilih Ground Station bawaan satelit jika ada
    satSelect.addEventListener('change', function () {
        const selectedOption = satSelect.options[satSelect.selectedIndex];
        const defaultGsId = selectedOption.getAttribute('data-gs');
        if (defaultGsId) {
            gsSelect.value = defaultGsId;
        }
    });

    function formatDateTime(dateObj) {
        const pad = (n) => String(n).padStart(2, '0');
        return `${dateObj.getFullYear()}-${pad(dateObj.getMonth() + 1)}-${pad(dateObj.getDate())} ` +
               `${pad(dateObj.getHours())}:${pad(dateObj.getMinutes())}:${pad(dateObj.getSeconds())}`;
    }

    function formatDuration(seconds) {
        const mins = Math.floor(seconds / 60);
        const secs = Math.floor(seconds % 60);
        return `${mins}m ${secs}s`;
    }

    function getDirectionLabel(az) {
        const dirs = ['N', 'NE', 'E', 'SE', 'S', 'SW', 'W', 'NW'];
        return dirs[Math.round(az / 45) % 8];
    }

    function calculatePasses(tle1, tle2, observerLat, observerLon, observerAltKm, hours, minEl) {
        const satrec = satellite.twoline2satrec(tle1.trim(), tle2.trim());
        const observerGd = {
            longitude: satellite.degreesToRadians(observerLon),
            latitude: satellite.degreesToRadians(observerLat),
            height: observerAltKm
        };

        const now = new Date();
        const endTime = new Date(now.getTime() + hours * 3600 * 1000);
        const stepMs = 10 * 1000; // Langkah perhitungan setiap 10 detik

        const passes = [];
        let inPass = false;
        let currentPass = null;

        for (let t = now.getTime(); t <= endTime.getTime(); t += stepMs) {
            const time = new Date(t);
            const positionAndVelocity = satellite.propagate(satrec, time);
            if (!positionAndVelocity.position) continue;

            const gmst = satellite.gstime(time);
            const positionEcf = satellite.eciToEcf(positionAndVelocity.position, gmst);
            const lookAngles = satellite.ecfToLookAngles(observerGd, positionEcf);

            const elevation = satellite.radiansToDegrees(lookAngles.elevation);
            const azimuth = satellite.radiansToDegrees(lookAngles.azimuth);

            if (elevation >= minEl) {
                if (!inPass) {
                    inPass = true;
                    currentPass = {
                        aosTime: time,
                        aosAz: azimuth,
                        tcaTime: time,
                        maxEl: elevation,
                        losTime: time,
                        losAz: azimuth
                    };
                } else {
                    if (elevation > currentPass.maxEl) {
                        currentPass.maxEl = elevation;
                        currentPass.tcaTime = time;
                    }
                    currentPass.losTime = time;
                    currentPass.losAz = azimuth;
                }
            } else if (inPass) {
                inPass = false;
                currentPass.durationSec = (currentPass.losTime - currentPass.aosTime) / 1000;
                passes.push(currentPass);
                currentPass = null;
            }
        }

        if (inPass && currentPass) {
            currentPass.durationSec = (currentPass.losTime - currentPass.aosTime) / 1000;
            passes.push(currentPass);
        }

        return passes;
    }

    form.addEventListener('submit', function (e) {
        e.preventDefault();

        const satOpt = satSelect.options[satSelect.selectedIndex];
        const gsOpt = gsSelect.options[gsSelect.selectedIndex];

        if (!satOpt || !gsOpt) {
            alert('Pastikan data satelit dan stasiun bumi tersedia.');
            return;
        }

        const tle1 = satOpt.getAttribute('data-tle1');
        const tle2 = satOpt.getAttribute('data-tle2');
        const lat = parseFloat(gsOpt.getAttribute('data-lat'));
        const lon = parseFloat(gsOpt.getAttribute('data-lon'));
        const altKm = (parseFloat(gsOpt.getAttribute('data-alt')) || 0) / 1000.0;
        const hours = parseInt(document.getElementById('duration_hours').value);
        const minEl = parseFloat(document.getElementById('min_elevation').value);

        currentPasses = calculatePasses(tle1, tle2, lat, lon, altKm, hours, minEl);
        tbody.innerHTML = '';

        if (currentPasses.length === 0) {
            btnExport.disabled = true;
            tbody.innerHTML = `
                <tr>
                    <td colspan="9" class="pass-warn">
                        Tidak ditemukan lintasan satelit di atas elevasi <b>${minEl}&deg;</b> dalam <b>${hours} jam</b> ke depan.
                    </td>
                </tr>`;
            return;
        }

        btnExport.disabled = false;

        currentPasses.forEach((p, idx) => {
            let pillClass = 'qual-low';
            let qualityText = 'Rendah';
            if (p.maxEl >= 45) {
                pillClass = 'qual-opt';
                qualityText = 'Optimal (Tinggi)';
            } else if (p.maxEl >= 20) {
                pillClass = 'qual-mid';
                qualityText = 'Baik (Menengah)';
            }

            const row = `
                <tr>
                    <td style="color: var(--d-muted);">${idx + 1}</td>
                    <td>${formatDateTime(p.aosTime)}</td>
                    <td>${p.aosAz.toFixed(1)}&deg; (${getDirectionLabel(p.aosAz)})</td>
                    <td>${formatDateTime(p.tcaTime)}</td>
                    <td><strong style="color: var(--d-cyan);">${p.maxEl.toFixed(1)}&deg;</strong></td>
                    <td>${formatDateTime(p.losTime)}</td>
                    <td>${p.losAz.toFixed(1)}&deg; (${getDirectionLabel(p.losAz)})</td>
                    <td>${formatDuration(p.durationSec)}</td>
                    <td><span class="pill-qual ${pillClass}">${qualityText}</span></td>
                </tr>
            `;
            tbody.insertAdjacentHTML('beforeend', row);
        });
    });

    // Fitur Export CSV
    btnExport.addEventListener('click', function () {
        if (currentPasses.length === 0) return;

        const satName = satSelect.options[satSelect.selectedIndex].getAttribute('data-name');
        const gsName = gsSelect.options[gsSelect.selectedIndex].getAttribute('data-name');

        let csv = 'No,Satelit,Stasiun Bumi,Waktu AOS,Azimuth AOS (deg),Waktu TCA,Max Elevasi (deg),Waktu LOS,Azimuth LOS (deg),Durasi (detik)\n';
        currentPasses.forEach((p, idx) => {
            csv += `${idx + 1},"${satName}","${gsName}","${formatDateTime(p.aosTime)}",${p.aosAz.toFixed(2)},"${formatDateTime(p.tcaTime)}",${p.maxEl.toFixed(2)},"${formatDateTime(p.losTime)}",${p.losAz.toFixed(2)},${Math.round(p.durationSec)}\n`;
        });

        const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
        const link = document.createElement('a');
        link.href = URL.createObjectURL(blob);
        link.download = `Pass_Prediction_${satName.replace(/\s+/g, '_')}_${gsName.replace(/\s+/g, '_')}.csv`;
        link.click();
    });

    // Jalankan otomatis saat halaman pertama dibuka
    if (satSelect.options.length > 0 && gsSelect.options.length > 0) {
        satSelect.dispatchEvent(new Event('change'));
        form.dispatchEvent(new Event('submit'));
    }
});
</script>
@endpush