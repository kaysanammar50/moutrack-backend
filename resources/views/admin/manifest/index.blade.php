@extends('layouts.adventure')

@section('content')
<div class="container-fluid p-4">
    <div class="row g-4">
        <!-- Dashboard Summary — Clickable Filter Cards -->
        <div class="col-6 col-lg-3">
            <a href="{{ route('manifest.index') }}" class="text-decoration-none">
            <div class="card bg-primary text-white border-0 shadow-sm h-100" style="border-radius: 20px; background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%) !important; cursor: pointer; transition: transform .15s; {{ request('status') == '' ? 'ring:2px solid white;box-shadow:0 0 0 3px rgba(255,255,255,0.4);' : '' }}">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="bg-white bg-opacity-20 rounded-circle p-3 me-3 d-none d-md-block">
                        <i class="fas fa-users fa-2x"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 text-white-50 small fw-bold">TOTAL MANIFEST</h6>
                        <h2 class="mb-0 fw-black">{{ $counts['total'] ?? 0 }}</h2>
                    </div>
                </div>
            </div>
            </a>
        </div>
        <div class="col-6 col-lg-3">
            <a href="{{ route('manifest.index', ['status' => 'hiking']) }}" class="text-decoration-none">
            <div class="card text-white border-0 shadow-sm h-100" style="border-radius: 20px; background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important; cursor: pointer; transition: transform .15s; {{ request('status') == 'hiking' ? 'box-shadow:0 0 0 3px rgba(255,255,255,0.4);' : '' }}">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="bg-white bg-opacity-20 rounded-circle p-3 me-3 d-none d-md-block">
                        <i class="fas fa-hiking fa-2x"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 text-white-50 small fw-bold">SEDANG MENDAKI</h6>
                        <h2 class="mb-0 fw-black">{{ $counts['hiking'] ?? 0 }}</h2>
                    </div>
                </div>
            </div>
            </a>
        </div>
        <div class="col-6 col-lg-3">
            <a href="{{ route('manifest.index', ['status' => 'overdue']) }}" class="text-decoration-none">
            <div class="card text-white border-0 shadow-sm h-100 {{ ($counts['overdue'] ?? 0) > 0 ? 'pulse-red' : '' }}" style="border-radius: 20px; background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%) !important; cursor: pointer; transition: transform .15s; {{ request('status') == 'overdue' ? 'box-shadow:0 0 0 3px rgba(255,255,255,0.4);' : '' }}">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="bg-white bg-opacity-20 rounded-circle p-3 me-3 d-none d-md-block">
                        <i class="fas fa-clock fa-2x"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 text-white-50 small fw-bold">LEWAT WAKTU</h6>
                        <h2 class="mb-0 fw-black">{{ $counts['overdue'] ?? 0 }}</h2>
                    </div>
                </div>
            </div>
            </a>
        </div>
        <div class="col-6 col-lg-3">
            <a href="{{ route('manifest.index', ['status' => 'rejected']) }}" class="text-decoration-none">
            <div class="card text-dark border-0 shadow-sm h-100" style="border-radius: 20px; background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%) !important; cursor: pointer; transition: transform .15s; {{ request('status') == 'rejected' ? 'box-shadow:0 0 0 3px rgba(255,255,255,0.4);' : '' }}">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="bg-dark bg-opacity-10 rounded-circle p-3 me-3 d-none d-md-block">
                        <i class="fas fa-ban fa-2x text-white"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 text-white-50 small fw-bold">DIPULANGKAN</h6>
                        <h2 class="mb-0 fw-black text-white">{{ $counts['rejected'] ?? 0 }}</h2>
                    </div>
                </div>
            </div>
            </a>
        </div>

        <div class="col-12">
            <div class="card bg-dark text-white border-0 shadow-lg" style="border-radius: 20px; backdrop-filter: blur(10px); background: rgba(30,30,45,0.7) !important; border: 1px solid rgba(255,255,255,0.05) !important;">
                <div class="card-header bg-transparent border-0 d-flex flex-column flex-md-row justify-content-between align-items-md-center p-4 gap-3">
                    <div>
                        <h4 class="mb-0 text-white font-weight-bold">
                            <i class="fas fa-id-card me-2 text-primary"></i>Daftar Manifest Pendaki
                        </h4>
                        <p class="text-secondary small mb-0">Kelola izin dan status keberangkatan secara real-time</p>
                    </div>
                    
                    <div class="d-flex flex-wrap gap-2">
                        <form action="{{ route('manifest.index') }}" method="GET" class="d-flex gap-2">
                            <select name="status" class="form-select form-select-sm bg-dark text-white border-secondary rounded-pill px-3" style="width: auto;" onchange="this.form.submit()">
                                <option value="">Semua Status</option>
                                <option value="booked" {{ request('status') == 'booked' ? 'selected' : '' }}>Booked</option>
                                <option value="hiking" {{ request('status') == 'hiking' ? 'selected' : '' }}>Hiking</option>
                                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Dipulangkan</option>
                                <option value="overdue" {{ request('status') == 'overdue' ? 'selected' : '' }}>Overdue</option>
                            </select>
                            <div class="input-group input-group-sm" style="width: 200px;">
                                <input type="text" name="search" class="form-control bg-dark text-white border-secondary rounded-start-pill ps-3" placeholder="Cari pendaki..." value="{{ request('search') }}">
                                <button class="btn btn-outline-secondary rounded-end-pill" type="submit"><i class="fas fa-search"></i></button>
                            </div>
                        </form>
                        <button type="button" class="btn btn-primary btn-sm rounded-pill px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#createManifestModal">
                            <i class="fas fa-plus me-1"></i> Baru
                        </button>
                    </div>
                </div>

                <div class="card-body p-0">
                    <!-- Desktop Table -->
                    <div class="table-responsive d-none d-lg-block">
                        <table class="table table-dark table-hover align-items-center mb-0 border-0">
                            <thead>
                                <tr class="text-white small uppercase tracking-wider opacity-50">
                                    <th class="ps-4 py-3">Pendaki</th>
                                    <th>Gunung / Jalur</th>
                                    <th>Kode Booking</th>
                                    <th>Waktu Kembali</th>
                                    <th>Status</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($manifests as $m)
                                <tr class="align-middle">
                                    <td class="ps-4">
                                        <div class="d-flex py-2 align-items-center">
                                            <div class="position-relative">
                                                <img src="{{ $m->user?->avatar_url ?? 'https://ui-avatars.com/api/?name=User' }}" class="rounded-circle border border-2 border-primary shadow-sm" style="width: 42px; height: 42px; object-fit: cover;">
                                                <span class="position-absolute bottom-0 end-0 p-1 bg-{{ $m->status == 'hiking' ? 'success' : ($m->status == 'overdue' ? 'danger' : 'secondary') }} border border-light rounded-circle" style="width: 12px; height: 12px;"></span>
                                            </div>
                                            <div class="ms-3">
                                                <h6 class="mb-0 text-sm font-weight-bold text-white">{{ $m->user?->name ?? 'User' }}</h6>
                                                <span class="text-xs text-white opacity-50">{{ $m->user?->phone_number ?? '-' }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <span class="text-sm fw-bold text-white">{{ $m->gunung->nama_gunung ?? '-' }}</span>
                                            <span class="text-xs text-white opacity-50">{{ $m->jalur->nama_jalur ?? 'Umum' }}</span>
                                        </div>
                                    </td>
                                    <td><code class="text-primary bg-primary bg-opacity-10 px-2 py-1 rounded small">{{ $m->booking_code }}</code></td>
                                    <td>
                                        <div class="text-xs text-white fw-bold">{{ $m->expected_return_at->format('d M Y, H:i') }} WIB</div>
                                        @if($m->status === 'overdue')
                                            <div class="text-xs text-danger fw-bold mt-1">
                                                <i class="fas fa-exclamation-triangle me-1"></i>{{ $m->expected_return_at->diffForHumans() }}
                                            </div>
                                        @elseif(in_array($m->status, ['hiking']))
                                            <div class="text-xs text-white-50 mt-1">
                                                <i class="fas fa-hourglass-half me-1"></i>sisa {{ now()->diffForHumans($m->expected_return_at, true) }}
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            if ($m->equipment_status === 'rejected') {
                                                $badgeClass = 'bg-warning text-dark';
                                                $displayStatus = 'DIPULANGKAN';
                                            } else {
                                                $badgeClass = match($m->status) {
                                                    'booked' => 'bg-info text-dark',
                                                    'hiking' => 'bg-success',
                                                    'completed' => 'bg-secondary',
                                                    'overdue' => 'bg-danger pulse-red',
                                                    default => 'bg-secondary'
                                                };
                                                $displayStatus = strtoupper($m->status);
                                            }
                                        @endphp
                                        <span class="badge {{ $badgeClass }} rounded-pill px-3 py-2 text-xs fw-bold">
                                            {{ $displayStatus }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group">
                                            @if($m->status == 'booked')
                                                <form action="{{ route('manifest.checkin', $m->id) }}" method="POST" class="d-inline form-checkin">
                                                    @csrf
                                                    <button type="button" class="btn btn-sm btn-success border-0 px-3 btn-confirm-checkin"
                                                        data-name="{{ $m->user?->name }}"
                                                        title="Check-in: {{ $m->user?->name }}">
                                                        <i class="fas fa-sign-in-alt me-1"></i>Check-in
                                                    </button>
                                                </form>
                                            @elseif(in_array($m->status, ['hiking', 'overdue']))
                                                <form action="{{ route('manifest.checkout', $m->id) }}" method="POST" class="d-inline form-checkout">
                                                    @csrf
                                                    <button type="button" class="btn btn-sm btn-warning border-0 px-3 btn-confirm-checkout"
                                                        data-name="{{ $m->user?->name }}"
                                                        title="Check-out: {{ $m->user?->name }}">
                                                        <i class="fas fa-sign-out-alt me-1"></i>Check-out
                                                    </button>
                                                </form>
                                            @endif
                                            <button class="btn btn-sm btn-outline-info border-0 ms-1" data-bs-toggle="modal" data-bs-target="#detailModal{{ $m->id }}"
                                                title="Lihat detail manifest"><i class="fas fa-eye"></i></button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <i class="fas fa-folder-open fa-3x text-secondary opacity-25 mb-3 d-block"></i>
                                        <span class="text-secondary">Tidak ada data manifest ditemukan.</span>
                                        @if(request()->hasAny(['status','search']))
                                            <div class="mt-2"><a href="{{ route('manifest.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill">Reset Filter</a></div>
                                        @endif
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Mobile Cards View -->
                    <div class="d-lg-none p-3">
                        @forelse($manifests as $m)
                        <div class="card bg-white bg-opacity-5 border border-white border-opacity-10 rounded-4 mb-3 p-3">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="d-flex align-items-center">
                                    <img src="{{ $m->user?->avatar_url ?? 'https://ui-avatars.com/api/?name=User' }}" class="rounded-circle border border-2 border-primary" style="width: 40px; height: 40px; object-fit: cover;">
                                    <div class="ms-2">
                                        <h6 class="mb-0 text-white fw-bold">{{ $m->user?->name }}</h6>
                                        <span class="text-xs text-secondary">{{ $m->booking_code }}</span>
                                    </div>
                                </div>
                                @php
                                    if ($m->equipment_status === 'rejected') {
                                        $mobileBadge = 'bg-warning text-dark';
                                        $mobileStatus = 'DIPULANGKAN';
                                    } else {
                                        $mobileBadge = $m->status == 'hiking' ? 'bg-success' : ($m->status == 'overdue' ? 'bg-danger' : ($m->status == 'booked' ? 'bg-info text-dark' : 'bg-secondary'));
                                        $mobileStatus = strtoupper($m->status);
                                    }
                                @endphp
                                <span class="badge {{ $mobileBadge }} rounded-pill px-2 py-1 small">
                                    {{ $mobileStatus }}
                                </span>
                            </div>
                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <small class="text-secondary d-block">Gunung</small>
                                    <span class="text-white text-xs fw-bold">{{ $m->gunung->nama_gunung }}</span>
                                </div>
                                <div class="col-6">
                                    <small class="text-secondary d-block">Est. Kembali</small>
                                    <span class="text-white text-xs fw-bold {{ $m->status === 'overdue' ? 'text-danger' : '' }}">{{ $m->expected_return_at->format('d/m/y H:i') }}</span>
                                    @if($m->status === 'overdue')
                                        <small class="text-danger d-block"><i class="fas fa-exclamation-triangle"></i> {{ $m->expected_return_at->diffForHumans() }}</small>
                                    @endif
                                </div>
                            </div>
                            <div class="d-flex gap-2">
                                @if($m->status == 'booked')
                                    <form action="{{ route('manifest.checkin', $m->id) }}" method="POST" class="flex-grow-1 form-checkin">
                                        @csrf
                                        <button type="button" class="btn btn-success btn-sm w-100 rounded-pill btn-confirm-checkin" data-name="{{ $m->user?->name }}">
                                            <i class="fas fa-sign-in-alt me-1"></i>Check-in
                                        </button>
                                    </form>
                                @elseif(in_array($m->status, ['hiking', 'overdue']))
                                    <form action="{{ route('manifest.checkout', $m->id) }}" method="POST" class="flex-grow-1 form-checkout">
                                        @csrf
                                        <button type="button" class="btn btn-warning btn-sm w-100 rounded-pill btn-confirm-checkout" data-name="{{ $m->user?->name }}">
                                            <i class="fas fa-sign-out-alt me-1"></i>Check-out
                                        </button>
                                    </form>
                                @endif
                                <button class="btn btn-outline-info btn-sm rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#detailModal{{ $m->id }}">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-5">
                            <i class="fas fa-folder-open fa-3x text-secondary opacity-25 mb-3 d-block"></i>
                            <p class="text-secondary">Tidak ada data manifest ditemukan.</p>
                            @if(request()->hasAny(['status','search']))
                                <a href="{{ route('manifest.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill">Reset Filter</a>
                            @endif
                        </div>
                        @endforelse
                    </div>
                </div>
                
                <div class="card-footer bg-transparent border-0 px-4 pb-4">
                    {{ $manifests->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.pulse-red {
    animation: pulse-red 2s infinite;
    box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.7);
}

@keyframes pulse-red {
    0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.7); }
    70% { transform: scale(1); box-shadow: 0 0 0 10px rgba(220, 53, 69, 0); }
    100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(220, 53, 69, 0); }
}

.adventure-link i { min-width: 20px; font-size: 1.1rem; transition: transform 0.2s; }
.adventure-link:hover i { transform: scale(1.2); }
.text-white-50 { color: rgba(255, 255, 255, 0.8) !important; }
.text-muted { color: rgba(255, 255, 255, 0.7) !important; }
body.light-mode .text-white-50 { color: rgba(0, 0, 0, 0.7) !important; }
body.light-mode .text-muted { color: rgba(0, 0, 0, 0.6) !important; }

/* Icon Contrast for Sidebar */
.adventure-link i.text-info { color: #00d2ff !important; }
.adventure-link i.text-warning { color: #ffcc00 !important; }
.adventure-link i.text-success { color: #00ff88 !important; }
.adventure-link i.text-danger { color: #ff4d4d !important; }

body.light-mode .adventure-link i.text-info { color: #007bff !important; }
body.light-mode .adventure-link i.text-warning { color: #856404 !important; }
body.light-mode .adventure-link i.text-success { color: #155724 !important; }
body.light-mode .adventure-link i.text-danger { color: #721c24 !important; }

.table-dark {
    --bs-table-bg: transparent;
}

.avatar {
    transition: all 0.3s ease;
}

tr:hover .avatar {
    transform: scale(1.1);
}

.btn-link:hover {
    transform: translateY(-2px);
    transition: all 0.2s;
}
</style>

<!-- Modal Create Manifest -->
<div class="modal fade" id="createManifestModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content bg-dark text-white border-0 shadow-2xl" style="border-radius: 24px; backdrop-filter: blur(20px); background: rgba(30,30,45,0.95) !important; border: 1px solid rgba(255,255,255,0.1) !important;">
            <div class="modal-header border-0 p-4">
                <h5 class="modal-title fw-black"><i class="fas fa-plus-circle text-primary me-2"></i>REGISTRASI BARU</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('manifest.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">PILIH PENDAKI</label>
                        <select name="user_id" class="form-select bg-white bg-opacity-10 text-white border-0 rounded-3 py-2" required>
                             <option value="" class="bg-dark">-- Pilih Pendaki --</option>
                            @foreach($users as $u)
                                <option value="{{ $u->id_user }}" class="bg-dark">{{ $u->name ?? $u->username }} ({{ $u->phone_number ?? 'No HP Kosong' }})</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="row g-3">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-secondary small fw-bold">GUNUNG TUJUAN</label>
                            <select name="gunung_id" id="gunung_id" class="form-select bg-white bg-opacity-10 text-white border-0 rounded-3 py-2" required onchange="filterJalur()">
                                <option value="" class="bg-dark">-- Pilih --</option>
                                @foreach($gunungs as $g)
                                    <option value="{{ $g->id }}" class="bg-dark">{{ $g->nama_gunung }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label text-secondary small fw-bold">JALUR (OPSIONAL)</label>
                            <select name="jalur_id" id="jalur_id" class="form-select bg-white bg-opacity-10 text-white border-0 rounded-3 py-2">
                                <option value="" class="bg-dark">-- Pilih --</option>
                                @foreach($jalurs as $j)
                                    <option value="{{ $j->id }}" data-gunung="{{ $j->gunung_id }}" class="bg-dark">{{ $j->nama_jalur }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-secondary small fw-bold">UKURAN ROMBONGAN</label>
                            <input type="number" name="group_size" class="form-control bg-white bg-opacity-10 text-white border-0 rounded-3 py-2" value="1" min="1" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-secondary small fw-bold">ESTIMASI TURUN</label>
                            <input type="datetime-local" name="expected_return_at" class="form-control bg-white bg-opacity-10 text-white border-0 rounded-3 py-2" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">KONTAK DARURAT (HP/NAMA)</label>
                        <input type="text" name="emergency_contact" class="form-control bg-white bg-opacity-10 text-white border-0 rounded-3 py-2" placeholder="Contoh: 0812... (Ibu Kandung)" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">CATATAN LOGISTIK/KONDISI</label>
                        <textarea name="notes" class="form-control bg-white bg-opacity-10 text-white border-0 rounded-3 py-2" rows="3" placeholder="Contoh: Membawa tenda 2 person, logistik cukup 3 hari..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-5 fw-bold shadow-lg">Simpan Registrasi</button>
                </div>
            </form>
        </div>
        </div>
    </div>
</div>

<!-- MOVED Detail Modals (Outside Constraints) -->
@foreach($manifests as $m)
<div class="modal fade" id="detailModal{{ $m->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content text-start shadow-2xl" style="border-radius: 24px; border: 1px solid rgba(255,255,255,0.15); background: #0f172a !important; color: #fff !important;">
            <div class="modal-header border-0 p-4">
                <h5 class="modal-title fw-black"><i class="fas fa-fingerprint text-primary me-2"></i>DETAIL MANIFEST</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="text-center mb-4">
                    <img src="{{ $m->user?->avatar_url ?? 'https://ui-avatars.com/api/?name=User' }}" class="rounded-circle border border-4 border-emerald shadow-lg mb-3" style="width: 100px; height: 100px; object-fit: cover;">
                    <h4 class="mb-1 text-white fw-bold">{{ $m->user?->name }}</h4>
                    <span class="badge bg-primary rounded-pill px-3">{{ $m->booking_code }}</span>
                </div>

                <div class="row g-4">
                    <div class="col-6">
                        <div class="p-3 rounded-4 bg-white bg-opacity-10 border border-white border-opacity-20 h-100 shadow-sm">
                            <label class="text-emerald d-block small mb-1 fw-bold">Gunung / Jalur</label>
                            <span class="text-white fw-bold d-block">{{ $m->gunung->nama_gunung }}</span>
                            <div class="text-xs text-white-50">{{ $m->jalur->nama_jalur ?? 'Umum' }}</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 rounded-4 bg-white bg-opacity-10 border border-white border-opacity-20 h-100 shadow-sm">
                            <label class="text-info d-block small mb-1 fw-bold">Kontak Person</label>
                            <span class="text-white fw-bold d-block small">{{ $m->user?->phone_number }}</span>
                            <div class="text-xs text-white-50">{{ $m->user?->email }}</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 rounded-4 bg-white bg-opacity-10 border border-white border-opacity-20 h-100 shadow-sm">
                            <label class="text-secondary d-block small mb-1 fw-bold">Ukuran Rombongan</label>
                            <span class="text-white fw-bold"><i class="fas fa-users me-1 text-primary"></i>{{ $m->group_size ?? 1 }} Orang</span>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="p-3 rounded-4 bg-danger bg-opacity-10 border border-danger border-opacity-20">
                            <label class="text-danger d-block small fw-black mb-1"><i class="fas fa-heartbeat me-1"></i>KONTAK DARURAT (MANIFEST)</label>
                            <span class="text-white fw-bold">{{ $m->emergency_contact ?? ($m->user?->emergency_contact ?? 'Tidak Ada Data') }}</span>
                        </div>
                    </div>

                    <!-- GEAR INSPECTION SECTION -->
                    <div class="col-12 mt-4">
                        <h6 class="text-white fw-bold border-bottom border-secondary pb-2 mb-3"><i class="fas fa-backpack text-warning me-2"></i>Pemeriksaan Perlengkapan Fisik</h6>
                        @php
                            $equipmentList = is_array($m->equipment_list) ? $m->equipment_list : (json_decode($m->equipment_list, true) ?? []);
                        @endphp
                        
                        @if(!empty($equipmentList))
                            <div class="bg-dark p-3 rounded-3 border border-secondary mb-3">
                                <p class="text-white-50 small mb-2">Barang yang diklaim dibawa oleh pendaki:</p>
                                <div class="row g-2">
                                    @foreach($equipmentList as $item)
                                    <div class="col-6 col-md-4">
                                        <div class="form-check">
                                            <!-- Checkbox is for visual inspection by officer -->
                                            <input class="form-check-input" type="checkbox" value="" id="check_{{ $m->id }}_{{ $loop->index }}">
                                            <label class="form-check-label text-white small" for="check_{{ $m->id }}_{{ $loop->index }}">
                                                {{ $item }}
                                            </label>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>

                            @if($m->equipment_status === 'pending')
                                <div class="d-flex gap-2">
                                    <form action="{{ route('manifest.verify_gear', $m->id) }}" method="POST" class="w-50">
                                        @csrf
                                        <input type="hidden" name="status" value="verified">
                                        <button type="submit" class="btn btn-success w-100 fw-bold rounded-pill"><i class="fas fa-check-circle me-1"></i> Lolos Verifikasi</button>
                                    </form>
                                    <form action="{{ route('manifest.verify_gear', $m->id) }}" method="POST" class="w-50">
                                        @csrf
                                        <input type="hidden" name="status" value="rejected">
                                        <button type="submit" class="btn btn-danger w-100 fw-bold rounded-pill" onclick="return confirm('Pendaki akan ditolak pendakiannya karena kurang alat. Lanjutkan?')"><i class="fas fa-times-circle me-1"></i> Tolak / Pulangkan</button>
                                    </form>
                                </div>
                            @else
                                <div class="alert {{ $m->equipment_status === 'verified' ? 'alert-success' : 'alert-danger' }} py-2 mb-0 border-0 rounded-3 text-center fw-bold">
                                    <i class="fas {{ $m->equipment_status === 'verified' ? 'fa-check' : 'fa-times' }} me-2"></i> 
                                    Status Pemeriksaan: {{ strtoupper($m->equipment_status) }}
                                </div>
                            @endif
                        @else
                            <div class="text-center p-3 bg-white bg-opacity-10 rounded-3">
                                <span class="text-white-50 small">Pendaki tidak mengisi daftar perlengkapan via aplikasi.</span>
                            </div>
                        @endif
                    </div>
                    <div class="col-6">
                        <div class="p-3 rounded-4 bg-white bg-opacity-10 border border-white border-opacity-20 h-100 shadow-sm">
                            <label class="text-emerald d-block small mb-1 fw-bold">Check-in</label>
                            <span class="text-white fw-bold small">{{ $m->check_in_at ? $m->check_in_at->format('d M Y H:i') : '-' }}</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 rounded-4 bg-white bg-opacity-10 border border-white border-opacity-20 h-100 shadow-sm">
                            <label class="text-warning d-block small mb-1 fw-bold">Estimasi Turun</label>
                            <span class="fw-bold small {{ $m->status == 'overdue' ? 'text-danger animate-pulse' : 'text-white' }}">
                                {{ $m->expected_return_at->format('d M Y H:i') }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 p-4">
                <button type="button" class="btn btn-secondary w-100 rounded-pill py-3 fw-bold" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endforeach

<script>
function filterJalur() {
    var gunungSelect = document.getElementById('gunung_id');
    var jalurSelect = document.getElementById('jalur_id');
    if(!gunungSelect || !jalurSelect) return;
    var gunungId = gunungSelect.value;
    var options = jalurSelect.querySelectorAll('option[data-gunung]');
    jalurSelect.value = "";
    options.forEach(function(opt) {
        opt.style.display = (!gunungId || opt.getAttribute('data-gunung') === gunungId) ? 'block' : 'none';
    });
}
document.addEventListener('DOMContentLoaded', function() {
    filterJalur();

    // ── SweetAlert: Check-in ──────────────────────────────────────
    document.querySelectorAll('.btn-confirm-checkin').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var name = this.dataset.name || 'pendaki ini';
            var form = this.closest('form');
            Swal.fire({
                title: 'Konfirmasi Check-in',
                html: '<b>' + name + '</b> akan dimulai sesi pendakiannya.<br><small class="text-muted">Tindakan ini tidak dapat dibatalkan.</small>',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#10b981',
                cancelButtonColor: '#6b7280',
                confirmButtonText: '<i class="fas fa-sign-in-alt me-1"></i> Ya, Check-in!',
                cancelButtonText: 'Batal',
                background: '#0f172a',
                color: '#fff',
            }).then(function(result) {
                if (result.isConfirmed) form.submit();
            });
        });
    });

    // ── SweetAlert: Check-out ─────────────────────────────────────
    document.querySelectorAll('.btn-confirm-checkout').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var name = this.dataset.name || 'pendaki ini';
            var form = this.closest('form');
            Swal.fire({
                title: 'Konfirmasi Check-out',
                html: '<b>' + name + '</b> telah turun dan keluar dari area pendakian?',
                icon: 'success',
                showCancelButton: true,
                confirmButtonColor: '#f59e0b',
                cancelButtonColor: '#6b7280',
                confirmButtonText: '<i class="fas fa-sign-out-alt me-1"></i> Ya, Check-out!',
                cancelButtonText: 'Batal',
                background: '#0f172a',
                color: '#fff',
            }).then(function(result) {
                if (result.isConfirmed) form.submit();
            });
        });
    });
});
</script>
@endsection
