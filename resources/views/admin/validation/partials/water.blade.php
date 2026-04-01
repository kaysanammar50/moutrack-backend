<div class="row">
    @forelse($waterPending as $water)
    <div class="col-md-12 mb-4">
        <div class="validation-card p-0 overflow-hidden shadow-lg border-0 bg-dark" style="border-left: 5px solid #10b981 !important;">
            <div class="row g-0">
                @if($water->foto)
                <div class="col-md-4">
                    <div class="position-relative h-100">
                        <img src="{{ $water->photo_url }}" class="img-fluid h-100 w-100" style="object-fit: cover; min-height: 250px;" alt="">
                        <div class="position-absolute top-0 start-0 m-3">
                            <span class="badge bg-success shadow-sm">WATER SIGNAL</span>
                        </div>
                    </div>
                </div>
                @endif
                <div class="col-md-{{ $water->foto ? '8' : '12' }} d-flex flex-column">
                    <div class="p-4 flex-grow-1">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <span class="status-badge-pending mb-2 d-inline-block">Pending Verification</span>
                                <h4 class="text-white fw-black mb-1 text-uppercase">{{ $water->nama_lokasi }}</h4>
                                <span class="text-success small"><i class="fas fa-mountain me-1"></i> {{ $water->gunung->nama_gunung }}</span>
                            </div>
                            <div class="text-end">
                                <h6 class="text-white mb-0 fw-bold">{{ $water->user->name ?? $water->user->username ?? 'Unknown Contributor' }}</h6>
                                <span class="text-muted small">Updated {{ $water->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="bg-white bg-opacity-10 p-3 rounded-3 h-100 border border-white border-opacity-5">
                                    <span class="text-white-50 d-block small uppercase mb-1" style="font-size: 10px; letter-spacing: 1px;">Supply Level</span>
                                    @php
                                        $statusClass = [
                                            'melimpah' => 'text-info',
                                            'kecil' => 'text-warning',
                                            'kering' => 'text-danger'
                                        ][$water->status] ?? 'text-secondary';
                                    @endphp
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-droplet me-2 {{ $statusClass }}"></i>
                                        <h3 class="{{ $statusClass }} fw-black mb-0 text-uppercase">{{ $water->status }}</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="bg-white bg-opacity-10 p-3 rounded-3 h-100 border border-white border-opacity-5">
                                    <span class="text-white-50 d-block small uppercase mb-1" style="font-size: 10px; letter-spacing: 1px;">Deployment Location</span>
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-crosshairs me-2 text-success"></i>
                                        <code class="text-success small fw-bold">{{ number_format($water->latitude, 5) }}, {{ number_format($water->longitude, 5) }}</code>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="p-4 bg-black bg-opacity-20 border-top border-white border-opacity-10">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex gap-2">
                                <form action="{{ route('validation.verify', ['type' => 'water', 'id' => $water->id]) }}" method="POST" class="d-flex align-items-center gap-3">
                                    @csrf
                                    <input type="hidden" name="status" value="approved">
                                    @if($water->foto)
                                    <div class="form-check mb-0">
                                        <input class="form-check-input" type="checkbox" name="post_to_community" id="postWater{{ $water->id }}" checked>
                                        <label class="form-check-label text-white-50 small" for="postWater{{ $water->id }}">
                                            Post to Community
                                        </label>
                                    </div>
                                    @endif
                                    <button class="btn btn-success px-4 fw-bold rounded-pill shadow-sm">
                                        <i class="fas fa-check-circle me-2"></i> VERIFY LOCATION
                                    </button>
                                </form>
                                <form action="{{ route('validation.destroy', ['type' => 'water', 'id' => $water->id]) }}" method="POST" onsubmit="return confirm('Hapus laporan mata air ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-outline-danger px-3 rounded-pill">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                            <div class="text-white-50 small pe-3"><i class="fas fa-shield-halved me-1"></i> Admin Authorization Required</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center py-5">
        <div class="bg-dark p-5 rounded-4 border border-secondary border-opacity-25 shadow-sm">
            <i class="fas fa-tint-slash text-info mb-3 opacity-50" style="font-size: 3rem;"></i>
            <h4 class="text-white fw-bold">NO PENDING SIGNALS</h4>
            <p class="text-white-50">All water resources are currently verified and operational.</p>
        </div>
    </div>
    @endforelse
</div>

<!-- History Table -->
<div class="mt-5 pt-4 border-top border-secondary border-opacity-25">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h5 class="text-white fw-bold mb-0">Resource Registry History</h5>
        <span class="badge bg-secondary px-3 py-2">{{ count($waterAll) }} Total Records</span>
    </div>
    <div class="table-responsive">
        <table class="table table-dark table-hover align-middle custom-table mb-0">
            <thead class="bg-black bg-opacity-30">
                <tr>
                    <th class="ps-3">Location Name</th>
                    <th>Mountain</th>
                    <th>Availability</th>
                    <th>Contributor</th>
                    <th>Verification</th>
                    <th>Timestamp</th>
                    <th class="text-end pe-3">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($waterAll as $w)
                <tr>
                    <td class="ps-3"><span class="text-white fw-bold">{{ $w->nama_lokasi }}</span></td>
                    <td><span class="badge bg-outline-success border border-success text-success">{{ $w->gunung->nama_gunung }}</span></td>
                    <td>
                         @php
                            $statusBadge = [
                                'melimpah' => 'info',
                                'kecil' => 'warning',
                                'kering' => 'danger'
                            ][$w->status] ?? 'secondary';
                        @endphp
                        <span class="text-{{ $statusBadge }} fw-bold text-uppercase" style="font-size: 11px;">
                            <i class="fas fa-circle me-1" style="font-size: 8px;"></i> {{ $w->status }}
                        </span>
                    </td>
                    <td>{{ $w->user->name ?? $w->user->username ?? 'Deleted User' }}</td>
                    <td>
                        @if($w->is_verified)
                            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3"><i class="fas fa-check-circle me-1"></i> VERIFIED</span>
                        @else
                            <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 px-3"><i class="fas fa-clock me-1"></i> PENDING</span>
                        @endif
                    </td>
                    <td class="small text-white-50">{{ $w->created_at->format('M d, Y') }}</td>
                    <td class="text-end pe-3">
                         <form action="{{ route('validation.destroy', ['type' => 'water', 'id' => $w->id]) }}" method="POST"class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger border-0"><i class="fas fa-trash"></i></button>
                         </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-3">
            {{ $waterAll->appends(['tab' => 'water'])->links() }}
        </div>
    </div>
</div>
