@extends('layouts.app')

@section('title', 'Data Dosen')

@section('content')

<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h4><i class="bi bi-person-badge-fill me-2 text-danger"></i>Data Dosen</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Dosen</li>
            </ol>
        </nav>
    </div>
    <a href="{{ route('dosen.create') }}" class="btn btn-merah">
        <i class="bi bi-plus-circle me-2"></i>Tambah Dosen
    </a>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show rounded-3">
    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="card card-akademik">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-akademik mb-0">
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>NIDN</th>
                        <th>Nama Dosen</th>
                        <th>Email</th>
                        <th>Program Studi</th>
                        <th>Jabatan</th>
                        <th>Status</th>
                        <th width="150" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dosens as $index => $dsn)
                    <tr>
                        <td class="text-muted">{{ $dosens->firstItem() + $index }}</td>
                        <td><code class="text-danger fw-bold">{{ $dsn->nidn }}</code></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="d-flex align-items-center justify-content-center"
                                     style="width:32px;height:32px;background:#EBF5FB;border-radius:50%;flex-shrink:0;">
                                    <i class="bi bi-person-fill" style="color:#2980B9;font-size:0.9rem;"></i>
                                </div>
                                <span class="fw-500">{{ $dsn->nama }}</span>
                            </div>
                        </td>
                        <td class="text-muted">{{ $dsn->email }}</td>
                        <td>{{ $dsn->prodi }}</td>
                        <td>{{ $dsn->jabatan }}</td>
                        <td>
                            @if($dsn->status == 'aktif')
                                <span class="badge-aktif">Aktif</span>
                            @else
                                <span class="badge-nonaktif">Non-Aktif</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <a href="{{ route('dosen.edit', $dsn->id) }}"
                               class="btn btn-warning btn-aksi me-1">
                                <i class="bi bi-pencil-fill"></i> Edit
                            </a>
                            <form action="{{ route('dosen.destroy', $dsn->id) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus data {{ $dsn->nama }}?')">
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
                            <i class="bi bi-person-badge fs-1 d-block mb-3" style="opacity:0.3;"></i>
                            <p class="mb-2">Belum ada data dosen</p>
                            <a href="{{ route('dosen.create') }}" class="btn btn-merah btn-sm">
                                <i class="bi bi-plus-circle me-1"></i>Tambah Pertama
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($dosens->hasPages())
        <div class="px-4 py-3 border-top">
            {{ $dosens->links() }}
        </div>
        @endif
    </div>
</div>

@endsection