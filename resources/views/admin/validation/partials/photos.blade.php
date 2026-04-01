<div class="row">
    @forelse($photosPending as $photo)
    <div class="col-md-12 mb-4">
        <div class="validation-card p-0 overflow-hidden shadow-lg border-0 bg-dark" style="border-left: 5px solid #3b82f6 !important;">
            <div class="row g-0">
                <div class="col-md-4">
                    <div class="position-relative h-100">
                        <img src="{{ $photo->photo_url }}" class="img-fluid h-100 w-100" style="object-fit: cover; min-height: 250px;" alt="">
                        <div class="position-absolute top-0 start-0 m-3">
                            <span class="badge bg-primary shadow-sm">COMMUNITY PHOTO</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-8 d-flex flex-column">
                    <div class="p-4 flex-grow-1">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <span class="status-badge-pending mb-2 d-inline-block">Awaiting validation</span>
                                <h4 class="text-white fw-black mb-1 text-uppercase">{{ $photo->gunung->nama_gunung ?? 'Unknown Mountain' }}</h4>
                                <span class="text-primary small"><i class="fas fa-user-circle me-1"></i> Contributed by {{ $photo->user->name ?? $photo->user->username ?? 'Anonymous' }}</span>
                            </div>
                            <div class="text-end">
                                <span class="text-muted small">Uploaded {{ $photo->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                        
                        <div class="bg-white bg-opacity-5 p-4 rounded-3 mb-3 border border-white border-opacity-5">
                            <p class="text-white mb-0 lead fst-italic" style="font-size: 1.1rem; line-height: 1.6;">
                                "{{ $photo->caption ?? 'No caption provided for this visual.' }}"
                            </p>
                        </div>
                    </div>

                    <div class="p-4 bg-black bg-opacity-20 border-top border-white border-opacity-10">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex gap-2">
                                <form action="{{ route('validation.verify', ['type' => 'photo', 'id' => $photo->id_photo]) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="status" value="approved">
                                    <button class="btn btn-success px-4 fw-bold rounded-pill shadow-sm">
                                        <i class="fas fa-check-circle me-2"></i> APPROVE CONTENT
                                    </button>
                                </form>
                                <form action="{{ route('validation.verify', ['type' => 'photo', 'id' => $photo->id_photo]) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="status" value="rejected">
                                    <button class="btn btn-outline-danger px-4 rounded-pill">
                                        REJECT
                                    </button>
                                </form>
                            </div>
                            <form action="{{ route('validation.destroy', ['type' => 'photo', 'id' => $photo->id_photo]) }}" method="POST" onsubmit="return confirm('Hapus permanen foto ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-link text-muted p-0 text-decoration-none small">
                                    <i class="fas fa-trash-alt me-1"></i> PERMANENT DELETE
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center py-5">
        <div class="bg-dark p-5 rounded-4 border border-secondary border-opacity-25 shadow-sm">
            <i class="fas fa-images text-primary mb-3 opacity-50" style="font-size: 3rem;"></i>
            <h4 class="text-white fw-bold">GALLERY SECURE</h4>
            <p class="text-white-50">No community photos waiting for approval.</p>
        </div>
    </div>
    @endforelse
</div>

<!-- History Table -->
<div class="mt-5 pt-4 border-top border-secondary border-opacity-25">
    <h5 class="text-white fw-bold mb-4">Content History Registry</h5>
    <div class="table-responsive">
        <table class="table table-dark table-hover align-middle custom-table mb-0">
            <thead class="bg-black bg-opacity-30">
                <tr>
                    <th class="ps-3">Visual</th>
                    <th>Contributor</th>
                    <th>Mountain</th>
                    <th>Status</th>
                    <th>Timestamp</th>
                    <th class="text-end pe-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($photosAll as $p)
                <tr>
                    <td class="ps-3">
                        <img src="{{ $p->photo_url }}" width="60" height="45" class="rounded object-fit-cover shadow-sm border border-white border-opacity-10" alt="">
                    </td>
                    <td>{{ $p->user->name ?? $p->user->username ?? 'Deleted User' }}</td>
                    <td><span class="badge bg-outline-primary border border-primary text-primary">{{ $p->gunung->nama_gunung ?? 'Deleted' }}</span></td>
                    <td>
                        <span class="badge {{ $p->status == 'approved' ? 'bg-success' : ($p->status == 'pending' ? 'bg-warning' : 'bg-danger') }} text-uppercase" style="font-size: 9px;">
                            {{ $p->status }}
                        </span>
                    </td>
                    <td class="small text-white-50">{{ $p->created_at->format('M d, Y H:i') }}</td>
                    <td class="text-end pe-3">
                        <div class="d-flex justify-content-end gap-1">
                             @if($p->status != 'approved')
                                <form action="{{ route('validation.verify', ['type' => 'photo', 'id' => $p->id_photo]) }}" method="POST">
                                    @csrf <input type="hidden" name="status" value="approved">
                                    <button class="btn btn-sm btn-outline-success border-0"><i class="fas fa-check"></i></button>
                                </form>
                             @endif
                             <form action="{{ route('validation.destroy', ['type' => 'photo', 'id' => $p->id_photo]) }}" method="POST">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger border-0"><i class="fas fa-trash"></i></button>
                             </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-3">
            {{ $photosAll->appends(['tab' => 'photos'])->links() }}
        </div>
    </div>
</div>
