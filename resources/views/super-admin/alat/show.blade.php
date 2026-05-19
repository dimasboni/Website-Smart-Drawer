@extends('layouts.super-admin')
@section('title', 'Detail Alat')
@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0"><i class="fas fa-box"></i> Detail Alat</h1>
            <p class="text-muted mb-0">Informasi lengkap alat laboratorium</p>
        </div>
        <div>
            <a href="{{ route('super-admin.alat.edit', $alat->id) }}" class="btn btn-warning me-2">
                <i class="fas fa-edit"></i> Edit
            </a>
            <a href="{{ route('super-admin.alat.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Foto & Status -->
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center p-4">
                    @if($alat->foto)
                        <img src="{{ asset('storage/' . $alat->foto) }}" alt="{{ $alat->nama_alat }}"
                             class="img-fluid rounded mb-3" style="max-height: 250px; object-fit: cover; width: 100%;">
                    @else
                        <div class="d-flex align-items-center justify-content-center bg-light rounded mb-3"
                             style="height: 250px;">
                            <i class="fas fa-box fa-5x text-muted"></i>
                        </div>
                    @endif

                    <h5 class="fw-bold mb-1">{{ $alat->nama_alat }}</h5>
                    <code class="text-muted">{{ $alat->kode_alat }}</code>

                    <div class="mt-3">
                        <span class="badge bg-info fs-6 me-2">{{ $alat->kategori }}</span>
                        <span class="badge {{ $alat->status === 'tersedia' ? 'bg-success' : 'bg-danger' }} fs-6">
                            {{ $alat->status === 'tersedia' ? 'Tersedia' : 'Tidak Tersedia' }}
                        </span>
                    </div>


                </div>
            </div>
        </div>

        <!-- Info Detail -->
        <div class="col-md-8 mb-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="m-0 fw-bold" style="color: #1f2937;">
                        <i class="fas fa-info-circle"></i> Informasi Alat
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="text-muted small">Kode Alat</label>
                            <p class="fw-bold mb-0"><code>{{ $alat->kode_alat }}</code></p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">Nama Alat</label>
                            <p class="fw-bold mb-0">{{ $alat->nama_alat }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">Kategori</label>
                            <p class="mb-0"><span class="badge bg-info">{{ $alat->kategori }}</span></p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">Kondisi</label>
                            <p class="mb-0">
                                @php
                                    $kondisiClass = match($alat->kondisi) {
                                        'baik' => 'bg-success',
                                        'rusak ringan' => 'bg-warning text-dark',
                                        'rusak berat' => 'bg-danger',
                                        default => 'bg-secondary',
                                    };
                                @endphp
                                <span class="badge {{ $kondisiClass }}">
                                    {{ ucfirst($alat->kondisi) }}
                                </span>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">Jumlah Total</label>
                            <p class="fw-bold mb-0">{{ $alat->jumlah_total }} unit</p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">Jumlah Tersedia</label>
                            <p class="mb-0">
                                <span class="badge fs-6 {{ $alat->jumlah_tersedia <= 3 ? 'bg-warning text-dark' : 'bg-success' }}">
                                    {{ $alat->jumlah_tersedia }} unit
                                </span>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">Lokasi Penyimpanan</label>
                            <p class="fw-bold mb-0">{{ $alat->lokasi_penyimpanan ?? '-' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">Ditambahkan</label>
                            <p class="fw-bold mb-0">{{ $alat->created_at->format('d M Y') }}</p>
                        </div>
                        @if($alat->deskripsi)
                        <div class="col-12">
                            <label class="text-muted small">Deskripsi</label>
                            <p class="mb-0">{{ $alat->deskripsi }}</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Statistik Stok -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="m-0 fw-bold" style="color: #1f2937;">
                        <i class="fas fa-chart-bar"></i> Statistik Stok
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row text-center g-3">
                        <div class="col-4">
                            <div class="p-3 rounded" style="background-color: #f0f9ff;">
                                <h4 class="fw-bold text-primary mb-0">{{ $alat->jumlah_total }}</h4>
                                <small class="text-muted">Total Unit</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-3 rounded" style="background-color: #f0fdf4;">
                                <h4 class="fw-bold text-success mb-0">{{ $alat->jumlah_tersedia }}</h4>
                                <small class="text-muted">Tersedia</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-3 rounded" style="background-color: #fff7ed;">
                                <h4 class="fw-bold text-warning mb-0">{{ $alat->jumlah_total - $alat->jumlah_tersedia }}</h4>
                                <small class="text-muted">Dipinjam</small>
                            </div>
                        </div>
                    </div>

                    @php
                        $persen = $alat->jumlah_total > 0
                            ? round(($alat->jumlah_tersedia / $alat->jumlah_total) * 100)
                            : 0;
                    @endphp
                    <div class="mt-3">
                        <div class="d-flex justify-content-between small text-muted mb-1">
                            <span>Ketersediaan</span>
                            <span>{{ $persen }}%</span>
                        </div>
                        <div class="progress" style="height: 10px;">
                            <div class="progress-bar {{ $persen <= 30 ? 'bg-danger' : ($persen <= 60 ? 'bg-warning' : 'bg-success') }}"
                                 role="progressbar" style="width: {{ $persen }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection