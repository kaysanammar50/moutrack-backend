@extends('layouts.adventure')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card bg-dark text-white border-0 shadow-lg" style="border-radius: 15px; backdrop-filter: blur(10px); background: rgba(30,30,40,0.8) !important;">
                <div class="card-header bg-transparent border-0 d-flex justify-content-between align-items-center p-4">
                    <div>
                        <h4 class="mb-0 text-white font-weight-bold">
                            <i class="fas fa-clipboard-list me-2 text-primary"></i>HIKER MANIFEST DESK
                        </h4>
                        <p class="text-secondary small mb-0">Manajemen Registrasi & Log Keberangkatan Pendaki</p>
                    </div>
                        <div class="d-flex flex-wrap gap-2">
                            <!-- Status Badges Summary -->
                            <div class="d-flex align-items-center me-3 border-end border-secondary pe-3">
                                <span class="badge bg-primary text-white me-2" title="Total Manifests">
                                    <i class="fas fa-users me-1"></i> {{ $counts['total'] ?? 0 }} Total
                                </span>
                                <span class="badge bg-success text-white me-2" title="Sedang Mendaki">
                                    <i class="fas fa-hiking me-1"></i> {{ $counts['hiking'] ?? 0 }} Hiking
                                </span>
                                <span class="badge bg-danger text-white pulse-red" title="Lewat Waktu">
                                    <i class="fas fa-exclamation-triangle me-1"></i> {{ $counts['overdue'] ?? 0 }} Overdue
                                </span>
                            </div>

                            <!-- Filter & Search Form -->
                            <form action="{{ route('manifest.index') }}" method="GET" class="d-flex gap-2 align-items-center">
                                <!-- Status Filter -->
                                <select name="status" class="form-select form-select-sm bg-dark text-white border-secondary" style="width: auto; height: 32px;" onchange="this.form.submit()">
                                    <option value="">Semua Status</option>
                                    <option value="booked" {{ request('status') == 'booked' ? 'selected' : '' }}>Booked</option>
                                    <option value="hiking" {{ request('status') == 'hiking' ? 'selected' : '' }}>Hiking</option>
                                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="overdue" {{ request('status') == 'overdue' ? 'selected' : '' }}>Overdue</option>
                                </select>

                                <!-- Search Bar -->
                                <div class="input-group input-group-sm" style="width: 250px;">
                                    <input type="text" name="search" class="form-control bg-dark text-white border-secondary" placeholder="Cari nama, booking..." value="{{ request('search') }}">
                                    <button class="btn btn-outline-secondary" type="submit">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                                
                                @if(request('search') || request('status'))
                                    <a href="{{ route('manifest.index') }}" class="btn btn-sm btn-outline-danger d-flex align-items-center justify-content-center" title="Reset Filters" style="height: 32px;">
                                        <i class="fas fa-times"></i>
                                    </a>
                                @endif
                            </form>

                            <!-- Add Button -->
                            <button type="button" class="btn btn-primary btn-sm rounded-pill px-4 ms-2" style="height: 32px;" data-bs-toggle="modal" data-bs-target="#createManifestModal">
                                <i class="fas fa-plus me-1"></i> Registrasi Baru
                            </button>
                        </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-dark table-hover align-items-center mb-0 border-0">
                            <thead>
                                <tr class="text-secondary opacity-7" style="font-size: 0.75rem;">
                                    <th class="ps-4">PENDAKI</th>
                                    <th>GUNUNG / JALUR</th>
                                    <th>KODE BOOKING</th>
                                    <th>ESTIMASI KEMBALI</th>
                                    <th>STATUS</th>
                                    <th class="text-center">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($manifests as $m)
                                <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                                    <td class="ps-4">
                                        <div class="d-flex py-1 align-items-center">
                                            <img src="{{ $m->user?->avatar_url ?? 'https://ui-avatars.com/api/?name=User' }}" class="avatar avatar-sm me-3 rounded-circle border border-2 border-primary" style="width: 36px; height: 36px; object-fit: cover;">
                                            <div class="d-flex flex-column justify-content-center">
                                                <h6 class="mb-0 text-sm font-weight-bold text-white">{{ $m->user?->name ?? 'Unknown User' }}</h6>
                                                <p class="text-xs text-secondary mb-0">
                                                    <i class="fas fa-phone-alt me-1"></i>{{ $m->user?->phone_number ?? '-' }}
                                                </p>
                                                @if($m->user?->emergency_contact)
                                                <p class="text-xs text-danger mb-0 mt-1" style="font-weight: 600;">
                                                    <i class="fas fa-heartbeat me-1"></i>Darurat: {{ $m->user->emergency_contact }}
                                                </p>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <p class="text-xs font-weight-bold mb-0 text-white">{{ $m->gunung->nama_gunung ?? '-' }}</p>
                                        <p class="text-xs text-secondary mb-0">{{ $m->jalur->nama_jalur ?? 'Jalur Umum' }}</p>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary rounded-pill font-weight-bold" style="font-size: 0.65rem;">{{ $m->booking_code }}</span>
                                    </td>
                                    <td>
                                        <p class="text-xs font-weight-bold mb-0 text-white">
                                            {{ $m->expected_return_at->format('d M Y') }}
                                        </p>
                                        <p class="text-xs text-secondary mb-0">
                                            {{ $m->expected_return_at->format('H:i') }} WIB
                                        </p>
                                    </td>
                                    <td>
                                        @if($m->status == 'booked')
                                            <span class="badge bg-info text-dark rounded-pill" style="font-size: 0.65rem;">BOOKED</span>
                                        @elseif($m->status == 'hiking')
                                            <span class="badge bg-success rounded-pill" style="font-size: 0.65rem;"><i class="fas fa-hiking me-1"></i>HIKING</span>
                                        @elseif($m->status == 'completed')
                                            <span class="badge bg-secondary rounded-pill" style="font-size: 0.65rem;">COMPLETED</span>
                                        @elseif($m->status == 'overdue')
                                            <span class="badge bg-danger rounded-pill pulse-red" style="font-size: 0.65rem;">OVERDUE</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if($m->status == 'booked')
                                            <form action="{{ route('manifest.checkin', $m->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-link text-success p-0" title="Check-in">
                                                    <i class="fas fa-sign-in-alt fs-5"></i>
                                                </button>
                                            </form>
                                        @elseif($m->status == 'hiking' || $m->status == 'overdue')
                                            <form action="{{ route('manifest.checkout', $m->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-link text-warning p-0" title="Check-out">
                                                    <i class="fas fa-sign-out-alt fs-5"></i>
                                                </button>
                                            </form>
                                        @endif
                                        <button class="btn btn-link text-info p-0 ms-2" title="Detail" data-bs-toggle="modal" data-bs-target="#detailModal{{ $m->id }}">
                                            <i class="fas fa-info-circle fs-5"></i>
                                        </button>

                                        <!-- Modal Detail -->
                                        <div class="modal fade" id="detailModal{{ $m->id }}" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content bg-dark text-white text-start" style="border-radius: 15px; border: 1px solid rgba(255,255,255,0.1);">
                                                    <div class="modal-header border-0 pb-0">
                                                        <h5 class="modal-title font-weight-bold"><i class="fas fa-id-card text-primary me-2"></i>Detail Manifest</h5>
                                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="d-flex align-items-center border-bottom border-secondary pb-3 mb-3">
                                                            <img src="{{ $m->user?->avatar_url ?? 'https://ui-avatars.com/api/?name=User' }}" class="rounded-circle me-3" style="width: 60px; height: 60px; object-fit: cover;">
                                                            <div>
                                                                <h5 class="mb-0">{{ $m->user?->name ?? 'Unknown' }}</h5>
                                                                <p class="text-secondary mb-0">{{ $m->user?->email ?? '-' }}</p>
                                                            </div>
                                                        </div>
                                                        <div class="row g-3">
                                                            <div class="col-6">
                                                                <small class="text-secondary d-block">Booking Code</small>
                                                                <strong>{{ $m->booking_code }}</strong>
                                                            </div>
                                                            <div class="col-6">
                                                                <small class="text-secondary d-block">Gunung / Jalur</small>
                                                                <strong>{{ $m->gunung->nama_gunung ?? '-' }} ({{ $m->jalur->nama_jalur ?? 'Umum' }})</strong>
                                                            </div>
                                                            <div class="col-6">
                                                                <small class="text-secondary d-block">No. Telepon</small>
                                                                <strong>{{ $m->user?->phone_number ?? '-' }}</strong>
                                                            </div>
                                                            <div class="col-6">
                                                                <div class="p-2 border border-danger rounded bg-danger bg-opacity-10">
                                                                    <small class="text-danger d-block fw-bold"><i class="fas fa-heartbeat me-1"></i>Kontak Darurat</small>
                                                                    <strong class="text-white">{{ $m->user?->emergency_contact ?? 'Belum Diisi' }}</strong>
                                                                </div>
                                                            </div>
                                                            <div class="col-6">
                                                                <small class="text-secondary d-block">Check-In</small>
                                                                <strong>{{ $m->check_in_at ? $m->check_in_at->format('d M Y H:i') : '-' }}</strong>
                                                            </div>
                                                            <div class="col-6">
                                                                <small class="text-secondary d-block">Estimasi Turun</small>
                                                                <strong class="{{ $m->status == 'overdue' ? 'text-danger pulse-red' : '' }}">
                                                                    {{ $m->expected_return_at->format('d M Y H:i') }}
                                                                </strong>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-secondary">
                                        <i class="fas fa-folder-open mb-3 fs-1 opacity-2"></i>
                                        <p>Tidak ada data manifest pendaki saat ini.</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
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
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark text-white" style="border-radius: 15px; border: 1px solid rgba(255,255,255,0.1);">
            <div class="modal-header border-bottom border-secondary">
                <h5 class="modal-title font-weight-bold"><i class="fas fa-plus-circle text-primary me-2"></i>Registrasi Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('manifest.store') }}" method="POST">
                @csrf
                <div class="modal-body text-start">
                    <div class="mb-3">
                        <label class="form-label text-secondary small">Pilih Pendaki</label>
                        <select name="user_id" class="form-select bg-dark text-white border-secondary" required>
                            <option value="">-- Pilih Pendaki --</option>
                            @foreach($users as $u)
                                <option value="{{ $u->id_user }}">{{ $u->name ?? $u->username }} ({{ $u->phone_number ?? 'No HP Kosong' }})</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label text-secondary small">Gunung Tujuan</label>
                        <select name="gunung_id" id="gunung_id" class="form-select bg-dark text-white border-secondary" required onchange="filterJalur()">
                            <option value="">-- Pilih Gunung --</option>
                            @foreach($gunungs as $g)
                                <option value="{{ $g->id }}">{{ $g->nama_gunung }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-secondary small">Jalur Pendakian</label>
                        <select name="jalur_id" id="jalur_id" class="form-select bg-dark text-white border-secondary">
                            <option value="">-- Pilih Jalur (Opsional) --</option>
                            @foreach($jalurs as $j)
                                <option value="{{ $j->id }}" data-gunung="{{ $j->gunung_id }}">{{ $j->nama_jalur }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-secondary small">Estimasi Turun (Tanggal & Jam)</label>
                        <input type="datetime-local" name="expected_return_at" class="form-control bg-dark text-white border-secondary" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-secondary small">Catatan (Opsi)</label>
                        <textarea name="notes" class="form-control bg-dark text-white border-secondary" rows="2" placeholder="Catatan kondisi, logistik, dll..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top border-secondary">
                    <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">Simpan Registrasi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function filterJalur() {
    var gunungSelect = document.getElementById('gunung_id');
    var jalurSelect = document.getElementById('jalur_id');
    
    if(!gunungSelect || !jalurSelect) return;
    
    var gunungId = gunungSelect.value;
    var options = jalurSelect.querySelectorAll('option[data-gunung]');
    
    jalurSelect.value = ""; // Reset
    
    options.forEach(function(opt) {
        if (!gunungId || opt.getAttribute('data-gunung') === gunungId) {
            opt.style.display = 'block';
        } else {
            opt.style.display = 'none';
        }
    });
}

// Call once on load in case a value is already selected
document.addEventListener('DOMContentLoaded', filterJalur);
</script>
@endsection
