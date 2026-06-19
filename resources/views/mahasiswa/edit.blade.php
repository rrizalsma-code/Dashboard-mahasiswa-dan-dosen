@extends('layouts.app')

@section('title', 'Edit Mahasiswa')

@section('content')

<div class="page-header">
    <h4><i class="bi bi-pencil-fill me-2 text-danger"></i>Edit Mahasiswa</h4>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('mahasiswa.index') }}">Mahasiswa</a></li>
            <li class="breadcrumb-item active">Edit</li>
        </ol>
    </nav>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="form-card">
            <h5 class="fw-bold mb-4 pb-3 border-bottom">
                <i class="bi bi-pencil-fill text-danger me-2"></i>Edit Data: {{ $mahasiswa->nama }}
            </h5>

            @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show rounded-3">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <strong>Terjadi kesalahan:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            {{-- method PUT untuk update --}}
            <form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="nim" class="form-label">NIM <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nim') is-invalid @enderror"
                               id="nim" name="nim" value="{{ old('nim', $mahasiswa->nim) }}">
                        @error('nim')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="nama" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nama') is-invalid @enderror"
                               id="nama" name="nama" value="{{ old('nama', $mahasiswa->nama) }}">
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-12">
                        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror"
                               id="email" name="email" value="{{ old('email', $mahasiswa->email) }}">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="jurusan" class="form-label">Jurusan <span class="text-danger">*</span></label>
                        <select class="form-select @error('jurusan') is-invalid @enderror"
                                id="jurusan" name="jurusan">
                            @foreach(['Teknik Informatika','Sistem Informasi','Manajemen','Akuntansi','Hukum','Kedokteran'] as $j)
                            <option value="{{ $j }}" {{ old('jurusan', $mahasiswa->jurusan) == $j ? 'selected' : '' }}>
                                {{ $j }}
                            </option>
                            @endforeach
                        </select>
                        @error('jurusan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-3">
                        <label for="angkatan" class="form-label">Angkatan <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('angkatan') is-invalid @enderror"
                               id="angkatan" name="angkatan"
                               value="{{ old('angkatan', $mahasiswa->angkatan) }}"
                               min="2000" max="{{ date('Y') }}">
                        @error('angkatan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-3">
                        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                        <select class="form-select @error('status') is-invalid @enderror"
                                id="status" name="status">
                            @foreach(['aktif' => 'Aktif', 'non-aktif' => 'Non-Aktif', 'lulus' => 'Lulus'] as $val => $label)
                            <option value="{{ $val }}" {{ old('status', $mahasiswa->status) == $val ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                            @endforeach
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex gap-2 mt-4 pt-3 border-top">
                    <button type="submit" class="btn btn-merah">
                        <i class="bi bi-save-fill me-2"></i>Update Data
                    </button>
                    <a href="{{ route('mahasiswa.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection