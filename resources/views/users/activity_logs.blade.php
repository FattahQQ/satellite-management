@extends('layouts.admin')

@section('title', 'User Activity Logs - Mission Control')

@section('content')
<div class="container-fluid py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h4 class="mb-0 text-light font-weight-bold">
                <i class="fas fa-history text-info mr-2"></i>User Activity &amp; Session Logs
            </h4>
            <small class="text-muted">Pemantauan waktu masuk (login), waktu keluar (logout), dan akses halaman pengguna</small>
        </div>
        <a href="{{ route('users.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="fas fa-users mr-1"></i> Manajemen User
        </a>
    </div>

    <div class="card bg-dark border-secondary shadow-sm mb-3">
        <div class="card-body py-2">
            <form method="GET" action="{{ route('activity-logs.index') }}" class="row g-2 align-items-end">
                <div class="col-md-4 mb-2 mb-md-0">
                    <label for="user_id" class="form-label small text-muted mb-1">Filter User</label>
                    <select name="user_id" id="user_id" class="form-control form-control-sm bg-secondary text-light border-0">
                        <option value="">-- Semua User --</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ (string) request('user_id') === (string) $user->id ? 'selected' : '' }}>
                                {{ $user->name }} ({{ $user->email }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3 mb-2 mb-md-0">
                    <label for="event_type" class="form-label small text-muted mb-1">Jenis Aktivitas</label>
                    <select name="event_type" id="event_type" class="form-control form-control-sm bg-secondary text-light border-0">
                        <option value="">-- Semua Event --</option>
                        <option value="login" {{ request('event_type') === 'login' ? 'selected' : '' }}>Login (Masuk)</option>
                        <option value="logout" {{ request('event_type') === 'logout' ? 'selected' : '' }}>Logout (Keluar)</option>
                        <option value="access" {{ request('event_type') === 'access' ? 'selected' : '' }}>Access (Akses Halaman)</option>
                    </select>
                </div>

                <div class="col-md-5 d-flex gap-2">
                    <button type="submit" class="btn btn-sm btn-info mr-2">
                        <i class="fas fa-filter mr-1"></i> Terapkan Filter
                    </button>
                    <a href="{{ route('activity-logs.index') }}" class="btn btn-sm btn-outline-light">
                        Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="card bg-dark border-secondary shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-dark table-hover table-striped mb-0 align-middle">
                    <thead class="text-uppercase small text-muted border-bottom border-secondary">
                        <tr>
                            <th>Waktu Catat</th>
                            <th>User</th>
                            <th>Event</th>
                            <th>Waktu Masuk</th>
                            <th>Waktu Keluar</th>
                            <th>Akses / Path</th>
                            <th>IP &amp; Perangkat</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        @forelse($logs as $log)
                            <tr>
                                <td class="text-nowrap">
                                    {{ $log->created_at?->format('Y-m-d H:i:s') ?? '-' }}
                                </td>
                                <td>
                                    <div class="font-weight-bold text-light">{{ $log->user?->name ?? 'User Terhapus' }}</div>
                                    <div class="text-muted">{{ $log->user?->email ?? '-' }}</div>
                                </td>
                                <td class="text-nowrap">
                                    @if($log->event_type === 'login')
                                        <span class="badge badge-success">LOGIN</span>
                                    @elseif($log->event_type === 'logout')
                                        <span class="badge badge-warning text-dark">LOGOUT</span>
                                    @else
                                        <span class="badge badge-info">ACCESS</span>
                                    @endif
                                </td>
                                <td class="text-nowrap text-success">
                                    {{ $log->logged_in_at?->format('Y-m-d H:i:s') ?? '-' }}
                                </td>
                                <td class="text-nowrap text-warning">
                                    {{ $log->logged_out_at?->format('Y-m-d H:i:s') ?? '-' }}
                                </td>
                                <td>
                                    @if($log->method)
                                        <span class="badge badge-secondary mr-1">{{ $log->method }}</span>
                                    @endif
                                    <code class="text-info">{{ $log->path ?? '-' }}</code>
                                </td>
                                <td>
                                    <div>{{ $log->ip_address ?? '-' }}</div>
                                    <div class="text-muted text-truncate" style="max-width: 240px;" title="{{ $log->user_agent }}">
                                        {{ $log->user_agent ?? '-' }}
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    Belum ada catatan aktivitas user yang sesuai filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($logs->hasPages())
            <div class="card-footer bg-dark border-secondary py-2">
                {{ $logs->links() }}
            </div>
        @endif
    </div>
</div>
@endsection