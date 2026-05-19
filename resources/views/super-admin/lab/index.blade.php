@extends('layouts.super-admin')

@section('title', 'Kelola Lab')

@section('content')
<div class="container-fluid px-4">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0"><i class="fas fa-flask"></i> Kelola Lab</h1>
            <p class="text-muted mb-0">Buat dan kelola semua laboratorium</p>
        </div>
        <a href="{{ route('super-admin.lab.create') }}" class="btn btn-primary btn-lg">
            <i class="fas fa-plus-circle"></i> Tambah Lab Baru
        </a>
    </div>

    {{-- Alert --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Stats Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center py-3">
                <div class="h2 mb-1 text-primary fw-bold">{{ $labs->count() }}</div>
                <div class="text-muted small">Total Lab</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center py-3">
                <div class="h2 mb-1 text-success fw-bold">{{ $labs->where('status','aktif')->count() }}</div>
                <div class="text-muted small">Lab Aktif</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center py-3">
                <div class="h2 mb-1 text-warning fw-bold">
                    {{ $labs->filter(fn($l) => !$l->adminLab)->count() }}
                </div>
                <div class="text-muted small">Lab Tanpa Admin</div>
            </div>
        </div>
    </div>

    {{-- Table --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 border-bottom">
            <h6 class="mb-0 fw-bold text-dark">
                <i class="fas fa-list me-2"></i>Daftar Lab ({{ $labs->count() }} lab)
            </h6>
        </div>
        <div class="card-body p-0">
            @if($labs->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Kode</th>
                            <th>Nama Lab</th>
                            <th>Lokasi</th>
                            <th class="text-center">Laci</th>
                            <th>Admin Lab</th>
                            <th class="text-center">Status</th>
                            <th class="text-center pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($labs as $lab)
                        <tr>
                            <td class="ps-4">
                                <code class="text-primary fw-bold">{{ $lab->kode_lab }}</code>
                            </td>
                            <td>
                                <strong>{{ $lab->nama_lab }}</strong>
                                @if($lab->deskripsi)
                                    <br><small class="text-muted">{{ Str::limit($lab->deskripsi, 50) }}</small>
                                @endif
                            </td>
                            <td>
                                <small class="text-muted">
                                    <i class="fas fa-map-marker-alt me-1"></i>
                                    {{ $lab->lokasi ?? '-' }}
                                </small>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-light text-dark border">
                                    {{ $lab->lacis_count }} laci
                                </span>
                            </td>
                            <td>
                                @if($lab->adminLab)
                                    <div class="d-flex align-items-center gap-2">
                                        <div style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,#667eea,#764ba2);color:white;display:flex;align-items:center;justify-content:center;font-weight:bold;font-size:13px;flex-shrink:0;">
                                            {{ strtoupper(substr($lab->adminLab->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="fw-semibold" style="font-size:13px;">{{ $lab->adminLab->name }}</div>
                                            <div class="text-muted" style="font-size:11px;">{{ $lab->adminLab->email }}</div>
                                        </div>
                                    </div>
                                @else
                                    <span class="badge bg-warning text-dark">
                                        <i class="fas fa-exclamation-triangle me-1"></i>Belum ada admin
                                    </span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($lab->status === 'aktif')
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-secondary">Nonaktif</span>
                                @endif
                            </td>
                            <td class="text-center pe-4">
                                <div class="btn-group">
                                    <a href="{{ route('super-admin.lab.edit', $lab) }}"
                                       class="btn btn-sm btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-danger"
                                            onclick="confirmDeleteLab({{ $lab->id }}, '{{ $lab->nama_lab }}')"
                                            title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                                <form id="delete-lab-{{ $lab->id }}"
                                      action="{{ route('super-admin.lab.destroy', $lab) }}"
                                      method="POST" class="d-none">
                                    @csrf @method('DELETE')
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
                <div class="text-center py-5 text-muted">
                    <i class="fas fa-flask fa-4x mb-3 opacity-25"></i>
                    <h5>Belum ada lab</h5>
                    <p>Mulai tambahkan laboratorium pertama Anda</p>
                    <a href="{{ route('super-admin.lab.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Tambah Lab Pertama
                    </a>
                </div>
            @endif
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
function confirmDeleteLab(id, name) {
    if (confirm(`Hapus lab "${name}"?\n\nLab hanya bisa dihapus jika tidak memiliki admin dan laci.`)) {
        document.getElementById('delete-lab-' + id).submit();
    }
}
</script>
@endpush