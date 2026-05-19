@extends('layouts.super-admin')

@section('title', 'Edit Admin')

@section('content')
<div class="container-fluid px-4">
    <div class="mb-4">
        <h1 class="h3 mb-0">
            <i class="fas fa-edit"></i> Edit Admin
        </h1>
        <p class="text-muted mb-0">Ubah data admin</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Form Edit Admin</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('super-admin.admins.update', $admin) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $admin->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nomor HP <span class="text-danger">*</span></label>
                            <input type="text" name="no_hp"
                                   class="form-control @error('no_hp') is-invalid @enderror"
                                   value="{{ old('no_hp', $admin->no_hp) }}" required>
                            @error('no_hp')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email', $admin->email) }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Role <span class="text-danger">*</span></label>
                            <select name="role" id="roleSelect"
                                    class="form-select @error('role') is-invalid @enderror" required>
                                <option value="admin"
                                    {{ old('role', $admin->role) == 'admin' ? 'selected' : '' }}>
                                    Admin Lab
                                </option>
                                <option value="user_admin"
                                    {{ old('role', $admin->role) == 'user_admin' ? 'selected' : '' }}>
                                    User Admin
                                </option>
                            </select>
                            @error('role')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Field Lab: hanya muncul jika role = Admin Lab --}}
                        <div class="mb-3" id="labField"
                             style="{{ old('role', $admin->role) == 'admin' ? '' : 'display:none;' }}">
                            <label class="form-label">
                                Lab yang Dikelola <span class="text-danger">*</span>
                            </label>

                            {{-- Info lab yang sedang di-assign (jika sudah ada) --}}
                            @if($admin->lab)
                                <div class="alert alert-info py-2 mb-2">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Saat ini mengelola:
                                    <strong>{{ $admin->lab->kode_lab }} - {{ $admin->lab->nama_lab }}</strong>
                                </div>
                            @endif

                            <select name="lab_id" id="labSelect"
                                    class="form-select @error('lab_id') is-invalid @enderror">
                                <option value="">-- Tidak Di-assign ke Lab --</option>
                                @foreach($labs as $lab)
                                    @php
                                        // Cek apakah lab ini sudah dipegang admin lain
                                        $takenByOther = $lab->adminLab && $lab->adminLab->id !== $admin->id;
                                    @endphp
                                    <option value="{{ $lab->id }}"
                                        {{ old('lab_id', $admin->lab_id) == $lab->id ? 'selected' : '' }}
                                        {{ $takenByOther ? 'disabled' : '' }}>
                                        {{ $lab->kode_lab }} - {{ $lab->nama_lab }}
                                        ({{ $lab->lokasi ?? 'Lokasi belum diisi' }})
                                        {{ $takenByOther ? '— Sudah ada admin lain' : '' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('lab_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text text-muted">
                                <i class="fas fa-info-circle"></i>
                                Setiap lab hanya bisa dikelola oleh 1 Admin Lab.
                                Lab yang sudah memiliki admin tidak bisa dipilih.
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password
                                <small class="text-muted">(Kosongkan jika tidak ingin mengubah)</small>
                            </label>
                            <input type="password" name="password"
                                   class="form-control @error('password') is-invalid @enderror">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" class="form-control">
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('super-admin.admins.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Admin
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const roleSelect = document.getElementById('roleSelect');
    const labField   = document.getElementById('labField');
    const labSelect  = document.getElementById('labSelect');

    roleSelect.addEventListener('change', function () {
        if (this.value === 'admin') {
            labField.style.display = 'block';
        } else {
            labField.style.display = 'none';
            labSelect.removeAttribute('required');
            labSelect.value = '';
        }
    });
</script>
@endpush