@extends('layouts.admin')

@section('title', 'Edit User')
@section('page-title', 'Edit User')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
    <li class="breadcrumb-item"><a href="{{ route('users.index') }}">Users</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@push('styles')
<style>
    .mc-card {
        background: var(--d-card);
        border: 1px solid var(--d-line);
        border-radius: var(--d-radius, 14px);
        overflow: hidden;
    }

    .mc-head {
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

    .mc-body { padding: 22px; }

    .mc-label {
        font-size: .82rem;
        font-weight: 600;
        color: var(--d-ink);
        margin-bottom: 6px;
        display: block;
    }

    .mc-control {
        background-color: var(--d-bg2) !important;
        border: 1px solid rgba(255, 255, 255, .12) !important;
        color: var(--d-ink) !important;
        border-radius: 9px !important;
        height: 40px;
        font-size: .88rem;
    }

    .mc-control:focus {
        border-color: var(--d-cyan) !important;
        box-shadow: 0 0 0 3px rgba(56, 189, 248, .16) !important;
    }

    .mc-btn-save {
        background: var(--d-blue);
        color: #ffffff;
        border: 1px solid rgba(56, 189, 248, .38);
        border-radius: 9px;
        padding: 8px 20px;
        font-size: .85rem;
        font-weight: 600;
    }

    .mc-btn-save:hover {
        background: #4b99ff;
        color: #ffffff;
    }
</style>
@endpush

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="mc-card">
            <div class="mc-head">
                <h3 class="mc-title">
                    <i class="fas fa-user-edit" style="color: var(--d-amber, #fbbf24);"></i>
                    Edit Operator / User — {{ $user->name }}
                </h3>
            </div>

            <form action="{{ route('users.update', $user) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mc-body">
                    <div class="form-group">
                        <label for="name" class="mc-label">Name</label>
                        <input type="text" id="name" name="name"
                               class="form-control mc-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $user->name) }}" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label for="email" class="mc-label">Email Address</label>
                        <input type="email" id="email" name="email"
                               class="form-control mc-control @error('email') is-invalid @enderror"
                               value="{{ old('email', $user->email) }}" required>
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label for="role" class="mc-label">Role</label>
                        <select id="role" name="role"
                                class="form-control mc-control @error('role') is-invalid @enderror"
                                {{ auth()->id() === $user->id ? 'disabled' : '' }} required>
                            <option value="user" {{ old('role', $user->role) === 'user' ? 'selected' : '' }}>User</option>
                            <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin</option>
                        </select>
                        @if(auth()->id() === $user->id)
                            <input type="hidden" name="role" value="{{ $user->role }}">
                            <small class="form-text" style="color: var(--d-muted);">Role akun yang sedang aktif tidak bisa diubah dari sini.</small>
                        @endif
                        @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="password" class="mc-label">New Password <span style="color: var(--d-muted); font-weight: 400;">(kosongkan jika tidak diubah)</span></label>
                            <input type="password" id="password" name="password"
                                   class="form-control mc-control @error('password') is-invalid @enderror">
                            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="form-group col-md-6">
                            <label for="password_confirmation" class="mc-label">Confirm New Password</label>
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                   class="form-control mc-control">
                        </div>
                    </div>

                    <div class="text-right mt-4 pt-3" style="border-top: 1px solid var(--d-line);">
                        <a href="{{ route('users.index') }}" class="btn btn-secondary mr-2" style="border-radius: 9px;">Cancel</a>
                        <button type="submit" class="btn mc-btn-save">
                            <i class="fas fa-save mr-1"></i> Update User
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection