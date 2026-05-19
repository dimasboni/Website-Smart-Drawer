@extends('layouts.super-admin')

@section('title', 'Tambah Lab Baru')

@section('content')
<div class="container-fluid px-4">
    <div class="mb-4">
        <h1 class="h3 mb-0"><i class="fas fa-plus-circle"></i> Tambah Lab Baru</h1>
        <p class="text-muted mb-0">Buat laboratorium baru untuk dikelola Admin Lab</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow border-0">
                <div class="card-header py-3 bg-primary text-white">
                    <h6 class="m-0 fw-bold">
                        <i class="fas fa-flask me-2"></i>Form Tambah Lab
                    </h6>
                </div>
                <div class="card-body p-4">

                    <div class="alert alert-info border-0" style="background:#eff6ff;">
                        <i class="fas fa-info-circle me-2 text-primary"></i>
                        <strong>Info:</strong> Setelah lab dibuat, Anda bisa assign Admin Lab
                        di menu <a href="{{ route('super-admin.admins.index') }}" class="fw-bold">Kelola Admin</a>.
                    </div>

                    <form action="{{ route('super-admin.lab.store') }}" method="POST">
                        @csrf

                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">
                                    Kode Lab <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="kode_lab"
                                       class="form-control @error('kode_lab') is-invalid @enderror"
                                       value="{{ old('kode_lab') }}"
                                       placeholder="Contoh: LAB-01" required>
                                @error('kode_lab')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Kode unik, tidak bisa diubah oleh Admin Lab</div>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label fw-semibold">
                                    Nama Lab <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="nama_lab"
                                       class="form-control @error('nama_lab') is-invalid @enderror"
                                       value="{{ old('nama_lab') }}"
                                       placeholder="Contoh: Lab Elektronika" required>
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
                                       value="{{ old('lokasi') }}"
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
                                    <option value="aktif" {{ old('status','aktif') == 'aktif' ? 'selected' : '' }}>
                                        Aktif
                                    </option>
                                    <option value="nonaktif" {{ old('status') == 'nonaktif' ? 'selected' : '' }}>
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
                                      placeholder="Deskripsi fungsi atau isi lab ini...">{{ old('deskripsi') }}</textarea>
                            @error('deskripsi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('super-admin.lab.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fas fa-save"></i> Simpan Lab
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection