@extends('layouts.app')

@section('title', 'Data Mahasiswa')

@section('content')

<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h4><i class="bi bi-people-fill me-2 text-danger"></i>Data Mahasiswa</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Mahasiswa</li>
            </ol>
        </nav>
    </div>
    <a href="{{ route('mahasiswa.create') }}" class="btn btn-merah">
        <i class="bi bi-plus-circle me-2"></i>Tambah Mahasiswa
    </a>
</div>

<!-- Alert sukses/error -->
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<!-- Tabel Data -->
<div class="card card-akademik">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-akademik mb-0">
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>NIM</th>
                        <th>Nama Lengkap</th>
                        <th>Email</th>
                        <th>Jurusan</th>
                        <th>Angkatan</th>
                        <th>Status</th>
                        <th width="150" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mahasiswas as $index => $mhs)
                    <tr>
                        <td class="text-muted">{{ $mahasiswas->firstItem() + $index }}</td>
                        <td><code class="text-danger fw-bold">{{ $mhs->nim }}</code></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="d-flex align-items-center justify-content-center"
                                     style="width:32px;height:32px;background:#FFF0EF;border-radius:50%;flex-shrink:0;">
                                    <i class="bi bi-person-fill text-danger" style="font-size:0.9rem;"></i>
                                </div>
                                <span class="fw-500">{{ $mhs->nama }}</span>
                            </div>
                        </td>
                        <td class="text-muted">{{ $mhs->email }}</td>
                        <td>{{ $mhs->jurusan }}</td>
                        <td>{{ $mhs->angkatan }}</td>
                        <td>
                            @if($mhs->status == 'aktif')
                                <span class="badge-aktif">Aktif</span>
                            @elseif($mhs->status == 'lulus')
                                <span class="badge-lulus">Lulus</span>
                            @else
                                <span class="badge-nonaktif">Non-Aktif</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <a href="{{ route('mahasiswa.edit', $mhs->id) }}"
                               class="btn btn-warning btn-aksi me-1">
                                <i class="bi bi-pencil-fill"></i> Edit
                            </a>
                            <form action="{{ route('mahasiswa.destroy', $mhs->id) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus data {{ $mhs->nama }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-aksi">
                                    <i class="bi bi-trash-fill"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="bi bi-people fs-1 d-block mb-3" style="opacity:0.3;"></i>
                            <p class="mb-2">Belum ada data mahasiswa</p>
                            <a href="{{ route('mahasiswa.create') }}" class="btn btn-merah btn-sm">
                                <i class="bi bi-plus-circle me-1"></i>Tambah Pertama
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($mahasiswas->hasPages())
        <div class="px-4 py-3 border-top">
            {{ $mahasiswas->links() }}
        </div>
        @endif
    </div>
</div>

@endsection