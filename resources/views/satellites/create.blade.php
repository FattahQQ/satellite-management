@extends('layouts.admin')

@section('title', 'Create Satellite')
@section('page-title', 'Add New Satellite')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
    <li class="breadcrumb-item"><a href="{{ route('satellites.index') }}">Satellites</a></li>
    <li class="breadcrumb-item active">Create</li>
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

    .mc-form-wrap { color: var(--d-ink); }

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
        padding: 16px 22px;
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
        padding: 22px;
    }

    .mc-divider {
        border: 0;
        border-top: 1px solid var(--d-line);
        margin: 20px 0;
    }

    .mc-label {
        font-size: .82rem;
        font-weight: 600;
        color: var(--d-ink);
        margin-bottom: 6px;
        display: block;
    }

    .mc-label .req {
        color: var(--d-coral);
    }

    .mc-label .opt {
        color: var(--d-muted);
        font-weight: 400;
        font-size: .76rem;
    }

    .mc-control {
        background-color: var(--d-bg2) !important;
        border: 1px solid rgba(255, 255, 255, .12) !important;
        color: var(--d-ink) !important;
        border-radius: 9px !important;
        font-size: .88rem;
    }

    input.mc-control, select.mc-control {
        height: 40px;
    }

    textarea.mc-control {
        padding: 10px 12px;
        resize: vertical;
    }

    .mc-control::placeholder {
        color: #6b7fa1 !important;
    }

    .mc-control:focus {
        border-color: var(--d-cyan) !important;
        box-shadow: 0 0 0 3px rgba(56, 189, 248, .16) !important;
    }

    .mc-control option {
        background-color: #0c1830;
        color: #eaf1ff;
    }

    .mc-tle-prefix {
        background-color: var(--d-card2) !important;
        border: 1px solid rgba(255, 255, 255, .12) !important;
        border-right: 0 !important;
        color: var(--d-cyan) !important;
        font-size: .8rem;
        font-weight: 700;
        border-radius: 9px 0 0 9px !important;
        min-width: 72px;
        justify-content: center;
    }

    .mc-tle-input {
        border-radius: 0 9px 9px 0 !important;
        font-size: .84rem;
        letter-spacing: .02em;
    }

    .mc-btn-lookup {
        background: rgba(56, 189, 248, .14);
        color: var(--d-cyan);
        border: 1px solid rgba(56, 189, 248, .35);
        border-radius: 0 9px 9px 0 !important;
        font-size: .82rem;
        font-weight: 600;
        padding: 0 14px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
        transition: all .15s ease;
    }

    .mc-btn-lookup:hover {
        background: rgba(56, 189, 248, .25);
        color: #ffffff;
        text-decoration: none;
    }

    .mc-hint {
        display: block;
        margin-top: 5px;
        font-size: .75rem;
        color: var(--d-muted);
    }

    .mc-file-box {
        background: var(--d-bg2);
        border: 1px dashed rgba(255, 255, 255, .18);
        border-radius: 10px;
        padding: 12px 14px;
    }

    .mc-file-input {
        color: var(--d-muted);
        font-size: .84rem;
        width: 100%;
    }

    .mc-file-input::file-selector-button {
        background: rgba(56, 189, 248, .16);
        color: var(--d-cyan);
        border: 1px solid rgba(56, 189, 248, .35);
        border-radius: 7px;
        padding: 5px 12px;
        margin-right: 12px;
        font-size: .8rem;
        font-weight: 600;
        cursor: pointer;
        transition: all .15s ease;
    }

    .mc-file-input::file-selector-button:hover {
        background: rgba(56, 189, 248, .28);
        color: #ffffff;
    }

    .mc-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 10px;
        padding: 16px 22px;
        border-top: 1px solid var(--d-line);
        background: rgba(12, 24, 48, .55);
    }

    .mc-btn-cancel {
        background: rgba(255, 255, 255, .07);
        color: var(--d-ink);
        border: 1px solid var(--d-line);
        border-radius: 9px;
        padding: 8px 18px;
        font-size: .85rem;
        font-weight: 600;
        text-decoration: none;
        transition: all .15s ease;
    }

    .mc-btn-cancel:hover {
        background: rgba(255, 255, 255, .14);
        color: #ffffff;
        text-decoration: none;
    }

    .mc-btn-save {
        background: var(--d-blue);
        color: #ffffff;
        border: 1px solid rgba(56, 189, 248, .35);
        border-radius: 9px;
        padding: 8px 20px;
        font-size: .85rem;
        font-weight: 600;
        box-shadow: 0 4px 14px rgba(47, 134, 255, .32);
        transition: all .16s ease;
    }

    .mc-btn-save:hover {
        background: #4b99ff;
        color: #ffffff;
    }
</style>
@endpush

@section('content')
<div class="mc-form-wrap">
    <div class="mc-card">
        <div class="mc-head">
            <h3 class="mc-title"><i class="fas fa-satellite"></i> Satellite Information</h3>
        </div>

        <form action="{{ route('satellites.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mc-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="name" class="mc-label">Satellite Name <span class="req">*</span></label>
                            <input type="text" class="form-control mc-control @error('name') is-invalid @enderror"
                                   id="name" name="name" value="{{ old('name') }}" required placeholder="e.g., Satellite">
                            @error('name') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group">
                            <label for="norad_id" class="mc-label">NORAD ID <span class="opt">(Opsional untuk Global Sync)</span></label>
                            <div class="input-group">
                                <input type="text" class="form-control mc-control @error('norad_id') is-invalid @enderror"
                                       id="norad_id" name="norad_id" value="{{ old('norad_id') }}" placeholder="Contoh: 25544 untuk ISS">
                                <div class="input-group-append">
                                    <a href="https://celestrak.org/satcat/search.php" target="_blank" class="mc-btn-lookup" title="Cari ID Satelit di CelesTrak">
                                        <i class="fas fa-search"></i> Cari ID
                                    </a>
                                </div>
                            </div>
                            @error('norad_id') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                            <small class="mc-hint">Isi ID ini untuk update dari CelesTrak. Kosongkan jika menggunakan server lokal.</small>
                        </div>

                        <div class="form-group">
                            <label for="tle_url" class="mc-label">Dynamic API URL <span class="opt">(Opsional)</span></label>
                            <input type="url" class="form-control mc-control @error('tle_url') is-invalid @enderror"
                                   id="tle_url" name="tle_url" value="{{ old('tle_url') }}"
                                   placeholder="Contoh: http://10.35.0.104/tle/LAPANSAT.txt">
                            @error('tle_url') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            <small class="mc-hint">Isi jika satelit memiliki link TLE spesifik. (Prioritas tertinggi saat update).</small>
                        </div>

                        <div class="form-group">
                            <label for="country" class="mc-label">Country <span class="req">*</span></label>
                            <input type="text" class="form-control mc-control @error('country') is-invalid @enderror"
                                   id="country" name="country" value="{{ old('country') }}" required placeholder="e.g., Indonesia">
                            @error('country') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group mb-md-0">
                            <label for="launch_date" class="mc-label">Launch Date <span class="req">*</span></label>
                            <input type="date" class="form-control mc-control @error('launch_date') is-invalid @enderror"
                                   id="launch_date" name="launch_date" value="{{ old('launch_date') }}" required>
                            @error('launch_date') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="orbit_type" class="mc-label">Orbit Type <span class="req">*</span></label>
                            <select class="form-control mc-control @error('orbit_type') is-invalid @enderror" id="orbit_type" name="orbit_type" required>
                                <option value="LEO" {{ old('orbit_type') == 'LEO' ? 'selected' : '' }}>LEO (Low Earth Orbit)</option>
                                <option value="MEO" {{ old('orbit_type') == 'MEO' ? 'selected' : '' }}>MEO (Medium Earth Orbit)</option>
                                <option value="GEO" {{ old('orbit_type') == 'GEO' ? 'selected' : '' }}>GEO (Geostationary Orbit)</option>
                            </select>
                            @error('orbit_type') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group">
                            <label for="status" class="mc-label">Status <span class="req">*</span></label>
                            <select class="form-control mc-control @error('status') is-invalid @enderror" id="status" name="status" required>
                                <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            @error('status') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group mb-md-0">
                            <label for="ground_station_id" class="mc-label">Ground Station</label>
                            <select class="form-control mc-control @error('ground_station_id') is-invalid @enderror" id="ground_station_id" name="ground_station_id">
                                <option value="">Select Ground Station</option>
                                @foreach($groundStations as $gs)
                                    <option value="{{ $gs->id }}" {{ old('ground_station_id') == $gs->id ? 'selected' : '' }}>{{ $gs->name }}</option>
                                @endforeach
                            </select>
                            @error('ground_station_id') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                <hr class="mc-divider">

                <div class="form-group">
                    <label class="mc-label">Two-Line Element (TLE) Data</label>
                    <div class="input-group mb-2">
                        <div class="input-group-prepend">
                            <span class="input-group-text mc-tle-prefix">Line 1</span>
                        </div>
                        <input type="text" name="tle_line1" class="form-control mc-control mc-tle-input font-weight-bold text-monospace @error('tle_line1') is-invalid @enderror"
                               maxlength="69" value="{{ old('tle_line1') }}" placeholder="1 25544U 98067A   23001.50000000  .00000000  00000-0  00000-0 0  9999">
                    </div>
                    @error('tle_line1') <small class="text-danger d-block mb-2">{{ $message }}</small> @enderror

                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text mc-tle-prefix">Line 2</span>
                        </div>
                        <input type="text" name="tle_line2" class="form-control mc-control mc-tle-input font-weight-bold text-monospace @error('tle_line2') is-invalid @enderror"
                               maxlength="69" value="{{ old('tle_line2') }}" placeholder="2 25544  51.6438 180.0000 0001000   0.0000 180.0000 15.50000000    01">
                    </div>
                    @error('tle_line2') <small class="text-danger d-block">{{ $message }}</small> @enderror
                    <small class="mc-hint">Setiap baris harus berisi persis 69 karakter (termasuk spasi).</small>
                </div>

                <div class="form-group">
                    <label for="image" class="mc-label">Satellite Image</label>
                    <div class="mc-file-box">
                        <input type="file" class="mc-file-input @error('image') is-invalid @enderror" id="image" name="image">
                    </div>
                    <small id="satImageHint" class="mc-hint">Pilih file gambar satelit (opsional).</small>
                    @error('image') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                </div>

                <div class="form-group mb-0">
                    <label for="description" class="mc-label">Description</label>
                    <textarea class="form-control mc-control @error('description') is-invalid @enderror" id="description" name="description" rows="3">{{ old('description') }}</textarea>
                    @error('description') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="mc-actions">
                <a href="{{ route('satellites.index') }}" class="mc-btn-cancel">Cancel</a>
                <button type="submit" class="btn mc-btn-save">
                    <i class="fas fa-save mr-1"></i> Save Satellite
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const fileInput = document.getElementById('image');
    const fileHint = document.getElementById('satImageHint');
    if (fileInput && fileHint) {
        fileInput.addEventListener('change', function () {
            const fileName = this.files && this.files.length > 0 ? this.files[0].name : null;
            fileHint.textContent = fileName ? `File terpilih: ${fileName}` : 'Pilih file gambar satelit (opsional).';
        });
    }
});
</script>
@endpush