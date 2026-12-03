@extends('layouts.admin')

@section('title', 'Edit Satellite')
@section('page-title', 'Update Satellite Data')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
    <li class="breadcrumb-item"><a href="{{ route('satellites.index') }}">Satellites</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@push('styles')
<style>
    .mc-form-wrap { color: var(--d-ink); }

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

    .mc-title i { color: var(--d-amber); }

    .mc-body { padding: 22px; }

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

    .mc-label .req { color: var(--d-coral); }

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

    input.mc-control, select.mc-control { height: 40px; }

    textarea.mc-control {
        padding: 10px 12px;
        resize: vertical;
    }

    .mc-control::placeholder { color: #6b7fa1 !important; }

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

    .mc-thumb {
        width: 110px;
        height: 78px;
        object-fit: cover;
        border-radius: 9px;
        border: 1px solid rgba(56, 189, 248, .3);
        box-shadow: 0 6px 16px rgba(2, 6, 23, .45);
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

    .mc-btn-update {
        background: rgba(251, 191, 36, .18);
        color: #fde68a;
        border: 1px solid rgba(251, 191, 36, .42);
        border-radius: 9px;
        padding: 8px 20px;
        font-size: .85rem;
        font-weight: 600;
        transition: all .16s ease;
    }

    .mc-btn-update:hover {
        background: rgba(251, 191, 36, .3);
        color: #ffffff;
    }
</style>
@endpush

@section('content')
<div class="mc-form-wrap">
    <div class="mc-card">
        <div class="mc-head">
            <h3 class="mc-title"><i class="fas fa-edit"></i> Edit: {{ $satellite->name }}</h3>
        </div>

        <form action="{{ route('satellites.update', $satellite) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="mc-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="name" class="mc-label">Satellite Name <span class="req">*</span></label>
                            <input type="text" class="form-control mc-control @error('name') is-invalid @enderror"
                                   id="name" name="name" value="{{ old('name', $satellite->name) }}" required>
                            @error('name') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group">
                            <label for="norad_id" class="mc-label">NORAD ID <span class="opt">(Opsional untuk Global Sync)</span></label>
                            <div class="input-group">
                                <input type="text" class="form-control mc-control @error('norad_id') is-invalid @enderror"
                                       id="norad_id" name="norad_id" value="{{ old('norad_id', $satellite->norad_id) }}" placeholder="Contoh: 25544 untuk ISS">
                                <div class="input-group-append">
                                    <a href="https://celestrak.org/NORAD/elements/table.php" target="_blank" class="mc-btn-lookup" title="Cari ID Satelit di CelesTrak">
                                        <i class="fas fa-search"></i> Cari ID
                                    </a>
                                </div>
                            </div>
                            @error('norad_id') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                            <small class="mc-hint">Isi ID ini untuk update otomatis dari CelesTrak.</small>
                        </div>

                        <div class="form-group">
                            <label for="tle_url" class="mc-label">Dynamic API URL <span class="opt">(Opsional)</span></label>
                            <input type="url" class="form-control mc-control @error('tle_url') is-invalid @enderror"
                                   id="tle_url" name="tle_url" value="{{ old('tle_url', $satellite->tle_url) }}"
                                   placeholder="Contoh: http://10.35.0.104/tle/LAPANSAT.txt">
                            @error('tle_url') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            <small class="mc-hint">Isi jika satelit memiliki link TLE spesifik. (Prioritas tertinggi saat update).</small>
                        </div>

                        <div class="form-group">
                            <label for="country" class="mc-label">Country <span class="req">*</span></label>
                            <input type="text" class="form-control mc-control @error('country') is-invalid @enderror"
                                   id="country" name="country" value="{{ old('country', $satellite->country) }}" required>
                            @error('country') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group mb-md-0">
                            <label for="launch_date" class="mc-label">Launch Date <span class="req">*</span></label>
                            <input type="date" class="form-control mc-control @error('launch_date') is-invalid @enderror"
                                   id="launch_date" name="launch_date" value="{{ old('launch_date', $satellite->launch_date->format('Y-m-d')) }}" required>
                            @error('launch_date') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="orbit_type" class="mc-label">Orbit Type <span class="req">*</span></label>
                            <select class="form-control mc-control @error('orbit_type') is-invalid @enderror" id="orbit_type" name="orbit_type" required>
                                <option value="LEO" {{ (old('orbit_type', $satellite->orbit_type) == 'LEO') ? 'selected' : '' }}>LEO</option>
                                <option value="MEO" {{ (old('orbit_type', $satellite->orbit_type) == 'MEO') ? 'selected' : '' }}>MEO</option>
                                <option value="GEO" {{ (old('orbit_type', $satellite->orbit_type) == 'GEO') ? 'selected' : '' }}>GEO</option>
                            </select>
                            @error('orbit_type') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group">
                            <label for="status" class="mc-label">Status <span class="req">*</span></label>
                            <select class="form-control mc-control @error('status') is-invalid @enderror" id="status" name="status" required>
                                <option value="active" {{ (old('status', $satellite->status) == 'active') ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ (old('status', $satellite->status) == 'inactive') ? 'selected' : '' }}>Inactive</option>
                            </select>
                            @error('status') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group mb-md-0">
                            <label for="ground_station_id" class="mc-label">Ground Station</label>
                            <select class="form-control mc-control @error('ground_station_id') is-invalid @enderror" id="ground_station_id" name="ground_station_id">
                                <option value="">Select Ground Station</option>
                                @foreach($groundStations as $gs)
                                    <option value="{{ $gs->id }}" {{ (old('ground_station_id', $satellite->ground_station_id) == $gs->id) ? 'selected' : '' }}>{{ $gs->name }}</option>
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
                               maxlength="69" value="{{ old('tle_line1', $satellite->tle_line1) }}">
                    </div>
                    @error('tle_line1') <small class="text-danger d-block mb-2">{{ $message }}</small> @enderror

                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text mc-tle-prefix">Line 2</span>
                        </div>
                        <input type="text" name="tle_line2" class="form-control mc-control mc-tle-input font-weight-bold text-monospace @error('tle_line2') is-invalid @enderror"
                               maxlength="69" value="{{ old('tle_line2', $satellite->tle_line2) }}">
                    </div>
                    @error('tle_line2') <small class="text-danger d-block">{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label for="image" class="mc-label">Satellite Image</label>
                    <div class="mb-2" id="editSatPreviewWrapper" style="{{ $satellite->image ? '' : 'display: none;' }}">
                        <img id="editSatPreview"
                             src="{{ $satellite->image ? asset('storage/' . $satellite->image) : '#' }}"
                             alt="{{ $satellite->name }}"
                             class="mc-thumb">
                    </div>
                    <div class="mc-file-box">
                        <input type="file" class="mc-file-input @error('image') is-invalid @enderror" id="image" name="image">
                    </div>
                    <small id="editSatImageHint" class="mc-hint">Biarkan kosong jika tidak ingin mengubah gambar satelit.</small>
                    @error('image') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                </div>

                <div class="form-group mb-0">
                    <label for="description" class="mc-label">Description</label>
                    <textarea class="form-control mc-control @error('description') is-invalid @enderror" id="description" name="description" rows="3">{{ old('description', $satellite->description) }}</textarea>
                    @error('description') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="mc-actions">
                <a href="{{ route('satellites.index') }}" class="mc-btn-cancel">Cancel</a>
                <button type="submit" class="btn mc-btn-update">
                    <i class="fas fa-edit mr-1"></i> Update Satellite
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
    const fileHint = document.getElementById('editSatImageHint');
    const previewWrapper = document.getElementById('editSatPreviewWrapper');
    const previewImg = document.getElementById('editSatPreview');

    if (fileInput) {
        fileInput.addEventListener('change', function () {
            const file = this.files && this.files.length > 0 ? this.files[0] : null;
            if (fileHint) {
                fileHint.textContent = file
                    ? `File baru terpilih: ${file.name}`
                    : 'Biarkan kosong jika tidak ingin mengubah gambar satelit.';
            }
            if (file && previewWrapper && previewImg) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    previewImg.src = e.target.result;
                    previewWrapper.style.display = 'block';
                };
                reader.readAsDataURL(file);
            }
        });
    }
});
</script>
@endpush