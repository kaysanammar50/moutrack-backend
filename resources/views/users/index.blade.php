@extends('layouts.adventure')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h6 class="text-safety-orange text-uppercase fw-bold ls-1 mb-1">Basecamp Members</h6>
        <h2 class="text-white fw-bold mb-0">Manajemen Pengguna <i class="fas fa-users ms-3 text-info"></i></h2>
    </div>
    <div class="bg-dark bg-opacity-50 p-2 rounded-pill border border-secondary d-flex align-items-center">
        <span class="badge bg-safety-orange text-dark me-2 rounded-pill">{{ $users->total() }} Users</span>
        <small class="text-white-50 me-2">Registered</small>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success bg-success bg-opacity-25 text-white border-success mb-4">
        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger bg-danger bg-opacity-25 text-white border-danger mb-4">
        <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
    </div>
@endif

<div class="glass-card p-4">
    
    <!-- Search Bar -->
    <form action="{{ route('users.index') }}" method="GET" class="mb-4 d-flex">
        <div class="input-group w-50">
            <span class="input-group-text bg-transparent border-secondary text-white-50"><i class="fas fa-search"></i></span>
            <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control bg-transparent text-white border-secondary" placeholder="Cari nama atau email...">
            <button type="submit" class="btn btn-outline-light border-secondary">Cari</button>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-borderless align-middle mb-0">
            <thead class="border-bottom border-secondary" style="border-color: rgba(255,255,255,0.1) !important;">
                <tr class="text-white-50 text-uppercase small ls-1">
                    <th>User Profile</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Bergabung</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-white">
                @forelse($users as $u)
                <tr>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="bg-gradient-to-br from-gray-700 to-gray-900 rounded-circle d-flex align-items-center justify-content-center me-3 border border-secondary" style="width: 45px; height: 45px;">
                                <span class="fw-bold text-white">{{ substr($u->name, 0, 1) }}</span>
                            </div>
                            <div>
                                <div class="fw-bold text-white">{{ $u->name }}</div>
                                <div class="small text-white-50">{{ $u->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="dropdown">
                            @if($u->role == 'admin')
                                <button class="btn btn-link p-0 text-decoration-none dropdown-toggle no-caret" data-bs-toggle="dropdown" {{ $u->id_user == auth()->id() ? 'disabled' : '' }}>
                                    <span class="badge bg-danger text-white"><i class="fas fa-shield-alt me-1"></i> ADMIN</span>
                                </button>
                            @elseif($u->role == 'officer')
                                <button class="btn btn-link p-0 text-decoration-none dropdown-toggle no-caret" data-bs-toggle="dropdown">
                                    <span class="badge bg-primary text-white"><i class="fas fa-user-tie me-1"></i> OFFICER</span>
                                    @if($u->gunung)
                                        <div class="small fw-normal opacity-75 mt-1">{{ $u->gunung->nama_gunung }}</div>
                                    @endif
                                </button>
                            @elseif($u->role == 'sar')
                                <button class="btn btn-link p-0 text-decoration-none dropdown-toggle no-caret" data-bs-toggle="dropdown">
                                    <span class="badge bg-warning text-dark"><i class="fas fa-life-ring me-1"></i> SAR</span>
                                    @if($u->gunung)
                                        <div class="small fw-normal opacity-75 mt-1">{{ $u->gunung->nama_gunung }}</div>
                                    @endif
                                </button>
                            @else
                                <button class="btn btn-link p-0 text-decoration-none dropdown-toggle no-caret" data-bs-toggle="dropdown">
                                    <span class="badge bg-secondary bg-opacity-25 text-white-50 border border-secondary border-opacity-25">Member</span>
                                </button>
                            @endif

                            @if($u->id_user != auth()->id())
                            <ul class="dropdown-menu dropdown-menu-dark shadow-lg border-secondary" style="min-width: 250px;">
                                <li><h6 class="dropdown-header">Ganti Role</h6></li>
                                <li>
                                    <form action="{{ url('/users/update-role/'.$u->id_user) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="role" value="admin">
                                        <button type="submit" class="dropdown-item {{ $u->role == 'admin' ? 'active' : '' }}">Admin</button>
                                    </form>
                                </li>
                                <li><hr class="dropdown-divider border-secondary opacity-50"></li>
                                <li><h6 class="dropdown-header">Petugas Regional (Pilih Gunung)</h6></li>
                                <li class="px-3 py-2">
                                    <form action="{{ url('/users/update-role/'.$u->id_user) }}" method="POST">
                                        @csrf
                                        <select name="gunung_id" class="form-select form-select-sm bg-dark text-white border-secondary mb-2" required>
                                            <option value="">-- Pilih Gunung --</option>
                                            @foreach($gunungs as $g)
                                                <option value="{{ $g->id }}" {{ $u->gunung_id == $g->id ? 'selected' : '' }}>{{ $g->nama_gunung }}</option>
                                            @endforeach
                                        </select>
                                        <div class="d-flex gap-1">
                                            <button type="submit" name="role" value="officer" class="btn btn-primary btn-sm flex-grow-1">Update Officer</button>
                                            <button type="submit" name="role" value="sar" class="btn btn-warning btn-sm flex-grow-1">Update SAR</button>
                                        </div>
                                    </form>
                                </li>
                                <li><hr class="dropdown-divider border-secondary opacity-50"></li>
                                <li>
                                    <form action="{{ url('/users/update-role/'.$u->id_user) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="role" value="user">
                                        <button type="submit" class="dropdown-item {{ $u->role == 'user' ? 'active' : '' }}">Jadikan Member Biasa</button>
                                    </form>
                                </li>
                            </ul>
                            @endif
                        </div>
                    </td>
                    <td>
                        <!-- Simulation Status -->
                        <span class="text-success small"><i class="fas fa-circle fa-xs me-1"></i> Active</span>
                    </td>
                    <td class="small text-white-50">
                        {{ $u->created_at->format('d M Y') }}
                    </td>
                    <td class="text-end">
                        @if($u->id_user != auth()->id())
                            <!-- 
                                ALUR DELETE (UPDATED):
                                1. Form Action mengarah ke url '/users/delete/{id_user}' (Pola Standard Mountrack).
                                2. Method HTML POST + @method('DELETE') untuk spoofing.
                                3. Request akan masuk ke route '/users/delete/{id}' di web.php.
                            -->
                            <form action="{{ url('/users/delete/' . $u->id_user) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus user ini? Data tidak bisa dikembalikan.')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm rounded-pill px-3 hover-bg-danger">
                                    <i class="fas fa-user-slash me-1"></i> Kick
                                </button>
                            </form>
                        @else
                            <button class="btn btn-secondary btn-sm rounded-pill px-3" disabled>It's You</button>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-5 text-white-50">
                        <i class="fas fa-users-slash fa-2x mb-3 opacity-25"></i>
                        <p class="mb-0">Tidak ada user ditemukan.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3 d-flex justify-content-center">
        {{ $users->appends(request()->input())->links() }}
    </div>
</div>
@endsection
