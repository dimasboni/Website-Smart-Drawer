@extends('layouts.super-admin')

@section('title', 'Edit Lab')

@section('content')
<div class="container-fluid px-4">
    <div class="mb-4">
        <h1 class="h3 mb-0"><i class="fas fa-edit"></i> Edit Lab</h1>
        <p class="text-muted mb-0">Ubah informasi laboratorium</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow border-0">
                <div class="card-header py-3 bg-warning text-dark">
                    <h6 class="m-0 fw-bold">
                        <i class="fas fa-flask me-2"></i>Form Edit Lab
                    </h6>
                </div>
                <div class="card-body p-4">

                    {{-- Info admin yang mengelola --}}
                    @if($lab->adminLab)
                        <div class="alert alert-success border-0 d-flex align-items-center gap-3" style="background:#f0fdf4;">
                            <i class="fas fa-user-check fa-lg text-success"></i>
                            <div>
                                <strong>Admin Lab:</strong> {{ $lab->adminLab->name }}
                                <span class="text-muted">({{ $lab->adminLab->email }})</span>
                                <br>
                                <small class="text-muted">
                                    Untuk mengganti admin, pergi ke
                                    <a href="{{ route('super-admin.admins.edit', $lab->adminLab) }}">Edit Admin</a>.
                                </small>
                            </div>
                        </div>
                    @else
                        <div class="alert alert-warning border-0" style="background:#fffbeb;">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Lab ini belum memiliki Admin Lab.
                            <a href="{{ route('super-admin.admins.create') }}" class="fw-bold ms-1">
                                Tambah Admin Lab →
                            </a>
                        </div>
                    @endif

                    <form action="{{ route('super-admin.lab.update', $lab) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">
                                    Kode Lab <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="kode_lab"
                                       class="form-control @error('kode_lab') is-invalid @enderror"
                                       value="{{ old('kode_lab', $lab->kode_lab) }}" required>
                                @error('kode_lab')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text text-warning">
                                    <i class="fas fa-lock"></i> Hanya Super Admin yang bisa ubah kode
                                </div>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label fw-semibold">
                                    Nama Lab <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="nama_lab"
                                       class="form-control @error('nama_lab') is-invalid @enderror"
                                       value="{{ old('nama_lab', $lab->nama_lab) }}" required>
                                @error('nama_lab')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-8">
                                <label class="form-label fw-semibold">Lokasi</label>
                                <input type="text" name="lokasi"
                                       class="form-control @error('lokasi') is-invalid @enderror"
                                       value="{{ old('lokasi', $lab->lokasi) }}"
                                       placeholder="Contoh: Gedung A Lantai 2">
                                @error('lokasi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">
                                    Status <span class="text-danger">*</span>
                                </label>
                                <select name="status"
                                        class="form-select @error('status') is-invalid @enderror" required>
                                    <option value="aktif" {{ old('status', $lab->status) == 'aktif' ? 'selected' : '' }}>
                                        Aktif
                                    </option>
                                    <option value="nonaktif" {{ old('status', $lab->status) == 'nonaktif' ? 'selected' : '' }}>
                                        Nonaktif
                                    </option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Deskripsi</label>
                            <textarea name="deskripsi" rows="3"
                                      class="form-control @error('deskripsi') is-invalid @enderror"
                                      placeholder="Deskripsi fungsi atau isi lab ini...">{{ old('deskripsi', $lab->deskripsi) }}</textarea>
                            @error('deskripsi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('super-admin.lab.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-warning px-4 text-dark fw-semibold">
                                <i class="fas fa-save"></i> Update Lab
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection