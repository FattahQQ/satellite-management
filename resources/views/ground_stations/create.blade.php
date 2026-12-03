@extends('layouts.admin')

@section('title', 'Create Ground Station')
@section('page-title', 'Create New Ground Station')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
    <li class="breadcrumb-item"><a href="{{ route('ground-stations.index') }}">Ground Stations</a></li>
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
        color: var(--d-coral);
    }

    .mc-body {
        padding: 22px;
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

    .mc-hint {
        display: block;
        margin-top: 5px;
        font-size: .75rem;
        color: var(--d-muted);
    }

    .mc-btn-auto {
        background: rgba(56, 189, 248, .14);
        color: var(--d-cyan);
        border: 1px solid rgba(56, 189, 248, .35);
        border-radius: 0 9px 9px 0 !important;
        font-size: .82rem;
        font-weight: 600;
        padding: 0 14px;
        transition: all .15s ease;
    }

    .mc-btn-auto:hover {
        background: rgba(56, 189, 248, .25);
        color: #ffffff;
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

    .mc-img-preview {
        max-height: 180px;
        object-fit: cover;
        border-radius: 10px;
        border: 1px solid rgba(56, 189, 248, .3);
        box-shadow: 0 6px 18px rgba(2, 6, 23, .45);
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
            <h3 class="mc-title"><i class="fas fa-broadcast-tower"></i> Ground Station Information</h3>
        </div>

        <form action="{{ route('ground-stations.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mc-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="name" class="mc-label">Station Name <span class="req">*</span></label>
                            <input type="text" class="form-control mc-control @error('name') is-invalid @enderror"
                                   id="name" name="name" value="{{ old('name') }}" required>
                            @error('name')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="country" class="mc-label">Country <span class="req">*</span></label>
                            <input type="text" class="form-control mc-control @error('country') is-invalid @enderror"
                                   id="country" name="country" value="{{ old('country') }}" required>
                            @error('country')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="location" class="mc-label">Location <span class="req">*</span></label>
                    <input type="text" class="form-control mc-control @error('location') is-invalid @enderror"
                           id="location" name="location" value="{{ old('location') }}"
                           placeholder="e.g., Jakarta, Java Island" required>
                    @error('location')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="latitude" class="mc-label">Latitude <span class="req">*</span></label>
                            <input type="number" step="0.0000001" class="form-control mc-control @error('latitude') is-invalid @enderror"
                                   id="latitude" name="latitude" value="{{ old('latitude') }}"
                                   placeholder="e.g., -6.2088" required>
                            @error('latitude')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                            <small class="mc-hint">Range: -90 to 90</small>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="longitude" class="mc-label">Longitude <span class="req">*</span></label>
                            <input type="number" step="0.0000001" class="form-control mc-control @error('longitude') is-invalid @enderror"
                                   id="longitude" name="longitude" value="{{ old('longitude') }}"
                                   placeholder="e.g., 106.8456" required>
                            @error('longitude')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                            <small class="mc-hint">Range: -180 to 180</small>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="altitude" class="mc-label">Altitude <span class="opt">(m)</span></label>
                            <div class="input-group">
                                <input type="number" step="any" class="form-control mc-control @error('altitude') is-invalid @enderror"
                                       id="altitude" name="altitude" value="{{ old('altitude', $groundStation->altitude ?? '') }}"
                                       placeholder="e.g., 260">
                                <div class="input-group-append">
                                    <button type="button" class="btn mc-btn-auto" onclick="fetchAltitude()" title="Ambil elevasi otomatis">
                                        <i class="fas fa-magic mr-1"></i> Auto
                                    </button>
                                </div>
                            </div>
                            @error('altitude')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                            <small class="mc-hint">Tinggi dpl (Meter). Klik "Auto" untuk isi via koordinat.</small>
                        </div>
                    </div>
                </div>

                <div class="form-group mt-2">
                    <label for="image" class="mc-label">Station Image <span class="opt">(Optional)</span></label>
                    <div class="mc-file-box">
                        <input type="file" class="mc-file-input @error('image') is-invalid @enderror"
                               id="image" name="image" accept="image/jpeg,image/png,image/jpg,image/webp" onchange="previewCreateImage(event)">
                    </div>
                    @error('image')
                        <span class="invalid-feedback d-block">{{ $message }}</span>
                    @enderror
                    <small class="mc-hint">Format: JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</small>

                    <div id="createImagePreviewWrapper" class="mt-3" style="display: none;">
                        <img id="createImagePreview" src="#" alt="Preview Station Image" class="mc-img-preview">
                    </div>
                </div>

                <div class="form-group mt-2 mb-0">
                    <label for="description" class="mc-label">Description</label>
                    <textarea class="form-control mc-control @error('description') is-invalid @enderror"
                              id="description" name="description" rows="4">{{ old('description') }}</textarea>
                    @error('description')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="mc-actions">
                <a href="{{ route('ground-stations.index') }}" class="mc-btn-cancel">
                    Cancel
                </a>
                <button type="submit" class="btn mc-btn-save">
                    <i class="fas fa-save mr-1"></i> Save Ground Station
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function previewCreateImage(event) {
        const input = event.target;
        const wrapper = document.getElementById('createImagePreviewWrapper');
        const preview = document.getElementById('createImagePreview');

        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                wrapper.style.display = 'block';
            };
            reader.readAsDataURL(input.files[0]);
        } else {
            preview.src = '#';
            wrapper.style.display = 'none';
        }
    }

    function fetchAltitude() {
        let lat = document.getElementById('latitude').value;
        let lng = document.getElementById('longitude').value;
        let altInput = document.getElementById('altitude');

        if (!lat || !lng) {
            alert('Silakan isi Latitude dan Longitude terlebih dahulu!');
            return;
        }

        let originalValue = altInput.value;
        altInput.placeholder = 'Mencari...';
        altInput.value = '';

        let apiUrl = `https://api.open-meteo.com/v1/elevation?latitude=${lat}&longitude=${lng}`;

        fetch(apiUrl)
            .then(response => {
                if (!response.ok) throw new Error('Network response failed');
                return response.json();
            })
            .then(data => {
                if (data.elevation && data.elevation.length > 0) {
                    let altitudeInMeters = data.elevation[0];
                    // Langsung dimasukkan dalam satuan Meter (tanpa dibagi 1000)
                    altInput.value = altitudeInMeters;
                } else {
                    altInput.value = originalValue;
                    alert('Altitude tidak ditemukan untuk koordinat tersebut.');
                }
            })
            .catch(error => {
                console.error('Error Fetching Altitude:', error);
                altInput.value = originalValue;
                alert('Gagal menghubungi server penyedia Elevasi.');
            });
    }
</script>
@endpush