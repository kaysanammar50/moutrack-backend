@extends('layouts.adventure')

@section('title', 'Broadcast Center - Command Command')

@section('content')
<div class="container-fluid py-4">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex align-items-center justify-content-between bg-dark p-4 rounded-3 border-start border-4 border-danger shadow-sm">
                <div>
                    <h6 class="text-danger fw-bold text-uppercase mb-1" style="letter-spacing: 2px;">Communication Intelligence</h6>
                    <h2 class="text-white fw-black mb-0">BROADCAST CENTER</h2>
                    <p class="text-white-50 mb-0 mt-2 small">Dispatch emergency alerts and critical information to all active devices.</p>
                </div>
                <div class="d-flex gap-3">
                    <a href="{{ url('/broadcast/create') }}" class="btn btn-danger btn-lg px-4 fw-bold rounded-pill shadow-lg border-0" style="background: linear-gradient(135deg, #ef4444, #991b1b);">
                        <i class="fas fa-tower-broadcast me-2"></i> NEW BROADCAST
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Strategic Overview -->
        <div class="col-lg-4 mb-4">
            <div class="card bg-dark border-secondary border-opacity-25 shadow-sm h-100 overflow-hidden">
                <div class="p-4 bg-black bg-opacity-20 border-bottom border-white border-opacity-5">
                    <h5 class="text-white fw-bold mb-0">Protocol Information</h5>
                </div>
                <div class="card-body p-4">
                    <div class="mb-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-primary bg-opacity-10 p-2 rounded-2 me-3">
                                <i class="fas fa-satellite-dish text-primary"></i>
                            </div>
                            <h6 class="text-white mb-0">Direct Integration</h6>
                        </div>
                        <p class="text-white-50 small">Messages are pushed directly to user devices via Firebase Cloud Messaging (FCM) on the <code>broadcast_alerts</code> topic.</p>
                    </div>

                    <div class="mb-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-warning bg-opacity-10 p-2 rounded-2 me-3">
                                <i class="fas fa-shield-halved text-warning"></i>
                            </div>
                            <h6 class="text-white mb-0">Urgensi Levels</h6>
                        </div>
                        <ul class="list-unstyled small">
                            <li class="d-flex align-items-center mb-2 text-white-50">
                                <i class="fas fa-circle text-info me-2" style="font-size: 8px;"></i> Information: General updates & tips.
                            </li>
                            <li class="d-flex align-items-center mb-2 text-white-50">
                                <i class="fas fa-circle text-warning me-2" style="font-size: 8px;"></i> Warning: Weather alerts & trail closures.
                            </li>
                            <li class="d-flex align-items-center text-white-50">
                                <i class="fas fa-circle text-danger me-2" style="font-size: 8px;"></i> Danger: SOS & active life threats.
                            </li>
                        </ul>
                    </div>

                    <div class="bg-black bg-opacity-30 p-3 rounded-3 border border-danger border-opacity-20 mt-4">
                        <span class="text-danger fw-bold d-block mb-1 small uppercase" style="font-size: 10px;">Notice</span>
                        <p class="text-white-50 mb-0" style="font-size: 11px;">Broadcasting creates a permanent record in the user's notification center. Misuse may cause evacuation panic.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Transmission Logs -->
        <div class="col-lg-8 mb-4">
            <div class="card bg-dark border-secondary border-opacity-25 shadow-sm h-100">
                <div class="p-4 bg-black bg-opacity-20 border-bottom border-white border-opacity-5 d-flex justify-content-between align-items-center">
                    <h5 class="text-white fw-bold mb-0">Transmission Registry</h5>
                    <span class="badge bg-secondary px-3 py-2">LIVE LOGS</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-dark table-hover align-middle mb-0 custom-table">
                            <thead class="bg-black bg-opacity-10 text-white-50">
                                <tr style="font-size: 11px; text-transform: uppercase; letter-spacing: 1px;">
                                    <th class="ps-4">Reference ID</th>
                                    <th>Message Payload</th>
                                    <th class="text-center">Analytics</th>
                                    <th>Timestamp</th>
                                    <th class="text-end pe-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($history as $h)
                                <tr>
                                    <td class="ps-4 text-muted small">#BC-{{ $h->id }}</td>
                                    <td>
                                        <div class="d-flex align-items-center mb-1">
                                            @php
                                                $typeColor = [
                                                    'info' => 'info',
                                                    'warning' => 'warning',
                                                    'danger' => 'danger'
                                                ][$h->type] ?? 'secondary';
                                            @endphp
                                            <span class="badge bg-{{ $typeColor }} me-2" style="font-size: 8px; width: 8px; height: 8px; padding: 0; border-radius: 50%;"></span>
                                            <span class="text-white fw-bold">{{ $h->judul }}</span>
                                        </div>
                                        <div class="text-white-50 small text-truncate" style="max-width: 350px;">{{ $h->isi }}</div>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex flex-column align-items-center">
                                            <span class="text-emerald fw-bold mb-0" style="font-size: 1.1rem;">{{ $h->read_count }}</span>
                                            <span class="text-white-50" style="font-size: 9px; text-transform: uppercase; letter-spacing: 0.5px;">Readers</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-white small mb-0">{{ $h->created_at->format('M d, Y') }}</div>
                                        <div class="text-white-50" style="font-size: 10px;">{{ $h->created_at->format('H:i') }} ({{ $h->created_at->diffForHumans() }})</div>
                                    </td>
                                    <td class="text-end pe-4">
                                        <form action="{{ url('/broadcast/'.$h->id) }}" method="POST" class="d-inline broadcast-delete-form" data-title="{{ $h->judul }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-sm btn-outline-danger border-0 btn-broadcast-delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <div class="opacity-25">
                                            <i class="fas fa-terminal fa-3x mb-3"></i>
                                            <h4 class="fw-bold">READY FOR TRANSMISSION</h4>
                                            <p>No previous broadcast alerts found in the registry.</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .fw-black { font-weight: 900 !important; }
    .custom-table tbody tr {
        transition: all 0.2s ease;
    }
    .custom-table tbody tr:hover {
        background-color: rgba(255,255,255,0.03) !important;
    }
    .ls-1 { letter-spacing: 1px; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.btn-broadcast-delete').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var form = this.closest('form');
            var title = form.dataset.title || 'siaran ini';
            Swal.fire({
                title: 'Hapus Riwayat Siaran?',
                html: 'Record <b>"' + title + '"</b> akan dihapus permanen dari registry.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: '<i class="fas fa-trash me-1"></i> Ya, Hapus!',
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
