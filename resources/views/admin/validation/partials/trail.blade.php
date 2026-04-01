<div class="row">
    @forelse($trailPending as $report)
    <div class="col-md-12 mb-4">
        <div class="validation-card p-0 overflow-hidden shadow-lg border-0 bg-dark" style="border-left: 5px solid #f59e0b !important;">
            <div class="row g-0">
                @if($report->foto)
                <div class="col-md-4">
                    <img src="{{ $report->photo_url }}" class="img-fluid h-100" style="object-fit: cover; min-height: 200px;" alt="">
                </div>
                @endif
                <div class="col-md-{{ $report->foto ? '8' : '12' }} p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <span class="status-badge-pending mb-2 d-inline-block">Pending Review</span>
                            <h4 class="text-white fw-black mb-1 text-uppercase">{{ $report->gunung->nama_gunung }}</h4>
                            <span class="text-success small"><i class="fas fa-map-marker-alt me-1"></i> {{ $report->jalur->nama_jalur ?? 'General Trail' }}</span>
                        </div>
                        <div class="text-end">
                            <h6 class="text-white mb-0 fw-bold">{{ $report->user->name ?? $report->user->username }}</h6>
                            <span class="text-muted small">Reported {{ $report->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                    
                    <div class="bg-white bg-opacity-10 p-3 rounded-3 mb-4">
                        <p class="text-white mb-0 lead" style="font-size: 1.1rem; line-height: 1.6;">
                            "{{ $report->laporan }}"
                        </p>
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex gap-2">
                            <form action="{{ route('validation.verify', ['type' => 'trail', 'id' => $report->id]) }}" method="POST" class="d-flex align-items-center gap-3">
                                @csrf
                                <input type="hidden" name="status" value="approved">
                                @if($report->foto)
                                <div class="form-check mb-0">
                                    <input class="form-check-input" type="checkbox" name="post_to_community" id="postTrail{{ $report->id }}" checked>
                                    <label class="form-check-label text-white-50 small" for="postTrail{{ $report->id }}">
                                        Post to Community
                                    </label>
                                </div>
                                @endif
                                <button class="btn btn-success px-4 fw-bold rounded-pill shadow-sm">
                                    <i class="fas fa-check me-2"></i> VERIFY & PUBLISH
                                </button>
                            </form>
                            <form action="{{ route('validation.destroy', ['type' => 'trail', 'id' => $report->id]) }}" method="POST" onsubmit="return confirm('Hapus laporan ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-outline-danger px-3 rounded-pill">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <span class="text-white-50 small">Validation Required</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center py-5">
        <div class="bg-dark p-5 rounded-4 border border-secondary border-opacity-25">
            <i class="fas fa-check-double text-success mb-3" style="font-size: 3rem;"></i>
            <h4 class="text-white fw-bold">TRAILS SECURE</h4>
            <p class="text-white-50">No trail hazard reports pending verification.</p>
        </div>
    </div>
    @endforelse
</div>

<!-- History Table -->
<div class="mt-5">
    <h5 class="text-white fw-bold mb-4">Verification Registry</h5>
    <div class="table-responsive">
        <table class="table table-dark table-hover align-middle custom-table">
            <thead>
                <tr>
                    <th>Ref ID</th>
                    <th>User</th>
                    <th>Mountain</th>
                    <th>Jalur</th>
                    <th>Report Summary</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($trailAll as $r)
                <tr>
                    <td class="text-muted small">#{{ $r->id }}</td>
                    <td>{{ $r->user->name ?? $r->user->username }}</td>
                    <td><span class="text-success fw-bold">{{ $r->gunung->nama_gunung }}</span></td>
                    <td class="small">{{ $r->jalur->nama_jalur ?? '-' }}</td>
                    <td><span class="text-truncate d-inline-block" style="max-width: 200px;">{{ $r->laporan }}</span></td>
                    <td>
                        <span class="badge {{ $r->status == 'verified' ? 'bg-success' : 'bg-warning' }} text-uppercase" style="font-size: 9px;">
                            {{ $r->status }}
                        </span>
                    </td>
                    <td class="small">{{ $r->created_at->format('M d, Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        {{ $trailAll->appends(['tab' => 'trail'])->links() }}
    </div>
</div>
