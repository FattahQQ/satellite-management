@extends('layouts.admin')

@section('title', 'Satellite Pass Prediction')
@section('page-title', 'Satellite Pass Prediction (AOS / TCA / LOS)')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
    <li class="breadcrumb-item active">Pass Prediction</li>
@endsection

@section('content')
<div class="row">
    <!-- Panel Filter Parameter -->
    <div class="col-md-12">
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-sliders-h mr-1"></i> Parameter Prediksi Lintasan</h3>
            </div>
            <div class="card-body">
                <form id="predictionForm">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="satellite_id">Pilih Satelit (Aktif & TLE Valid)</label>
                                <select id="satellite_id" class="form-control" required>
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
                            <div class="form-group">
                                <label for="ground_station_id">Pilih Stasiun Bumi</label>
                                <select id="ground_station_id" class="form-control" required>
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
                            <div class="form-group">
                                <label for="duration_hours">Rentang Prediksi</label>
                                <select id="duration_hours" class="form-control">
                                    <option value="12">12 Jam ke Depan</option>
                                    <option value="24" selected>24 Jam ke Depan</option>
                                    <option value="48">48 Jam (2 Hari)</option>
                                    <option value="72">72 Jam (3 Hari)</option>
                                    <option value="168">168 Jam (7 Hari)</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="min_elevation">Min. Elevasi (°)</label>
                                <input type="number" id="min_elevation" class="form-control" value="10" min="0" max="85" step="1" required>
                            </div>
                        </div>

                        <div class="col-md-2 d-flex align-items-end">
                            <div class="form-group w-100">
                                <button type="submit" class="btn btn-primary btn-block">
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
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title"><i class="fas fa-list-alt mr-1"></i> Jadwal Lintasan Satelit (<span id="timezoneLabel">WIB / UTC+7</span>)</h3>
                <div class="ml-auto">
                    <button type="button" id="btnExportCsv" class="btn btn-success btn-sm" disabled>
                        <i class="fas fa-file-csv mr-1"></i> Export CSV
                    </button>
                </div>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover table-bordered text-nowrap mb-0" id="predictionTable">
                    <thead class="thead-dark">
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
                            <td colspan="9" class="text-center text-muted py-4">
                                Pilih satelit dan stasiun bumi, lalu klik <b>Hitung Jadwal</b> untuk menampilkan prediksi lintasan.
                            </td>
                        </tr>
                    </tbody>
                </table>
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
                    <td colspan="9" class="text-center text-warning py-4">
                        Tidak ditemukan lintasan satelit di atas elevasi <b>${minEl}°</b> dalam <b>${hours} jam</b> ke depan.
                    </td>
                </tr>`;
            return;
        }

        btnExport.disabled = false;

        currentPasses.forEach((p, idx) => {
            let badgeClass = 'badge-secondary';
            let qualityText = 'Rendah';
            if (p.maxEl >= 45) {
                badgeClass = 'badge-success';
                qualityText = 'Optimal (Tinggi)';
            } else if (p.maxEl >= 20) {
                badgeClass = 'badge-info';
                qualityText = 'Baik (Menengah)';
            }

            const row = `
                <tr>
                    <td>${idx + 1}</td>
                    <td>${formatDateTime(p.aosTime)}</td>
                    <td>${p.aosAz.toFixed(1)}° (${getDirectionLabel(p.aosAz)})</td>
                    <td>${formatDateTime(p.tcaTime)}</td>
                    <td><strong>${p.maxEl.toFixed(1)}°</strong></td>
                    <td>${formatDateTime(p.losTime)}</td>
                    <td>${p.losAz.toFixed(1)}° (${getDirectionLabel(p.losAz)})</td>
                    <td>${formatDuration(p.durationSec)}</td>
                    <td><span class="badge ${badgeClass}">${qualityText}</span></td>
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