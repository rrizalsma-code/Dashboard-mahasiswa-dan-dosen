@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<!-- Page Header -->
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h4><i class="bi bi-speedometer2 me-2 text-danger"></i>Dashboard</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item active">Beranda</li>
            </ol>
        </nav>
    </div>
    <div class="text-muted small">
        <i class="bi bi-calendar3 me-1"></i>
        {{ \Carbon\Carbon::now()->isoFormat('dddd, D MMMM Y') }}
    </div>
</div>

<!-- Banner -->
@if(file_exists(public_path('images/banner.jpg')))
<div class="mb-4">
    <img src="{{ asset('images/banner.jpg') }}" alt="Banner"
         class="img-fluid rounded-3 w-100" style="max-height:200px;object-fit:cover;">
</div>
@else
<div class="mb-4 rounded-3 p-4 text-white"
     style="background: linear-gradient(135deg, #C0392B 0%, #922B21 50%, #641E16 100%); min-height: 140px; position: relative; overflow: hidden;">
    <div style="position:absolute;top:-40px;right:-40px;width:200px;height:200px;background:rgba(255,255,255,0.05);border-radius:50%;"></div>
    <div style="position:absolute;bottom:-60px;right:100px;width:160px;height:160px;background:rgba(255,255,255,0.05);border-radius:50%;"></div>
    <h3 class="fw-bold mb-1" style="position:relative;z-index:1;">
        <i class="bi bi-mortarboard-fill me-2"></i>Selamat Datang!
    </h3>
    <p class="mb-0 opacity-75" style="position:relative;z-index:1;">
        Dashboard Akademik Universitas Nusantara — Kelola data akademik dengan mudah dan efisien
    </p>
</div>
@endif

<!-- Kartu Statistik -->
<div class="row g-4 mb-4">
    <!-- Total Mahasiswa -->
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card stat-card-merah">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">Total Mahasiswa</div>
                    <div class="stat-number">{{ $totalMahasiswa }}</div>
                    <div class="mt-2" style="font-size:0.78rem;opacity:0.8;">
                        <i class="bi bi-people me-1"></i>
                        {{ $mahasiswaAktif }} aktif · {{ $mahasiswaLulus }} lulus
                    </div>
                </div>
                <i class="bi bi-people-fill stat-icon"></i>
            </div>
        </div>
    </div>

    <!-- Mahasiswa Aktif -->
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card stat-card-hijau">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">Mahasiswa Aktif</div>
                    <div class="stat-number">{{ $mahasiswaAktif }}</div>
                    <div class="mt-2" style="font-size:0.78rem;opacity:0.8;">
                        <i class="bi bi-check-circle me-1"></i>Sedang berkuliah
                    </div>
                </div>
                <i class="bi bi-person-check-fill stat-icon"></i>
            </div>
        </div>
    </div>

    <!-- Total Dosen -->
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card stat-card-biru">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">Total Dosen</div>
                    <div class="stat-number">{{ $totalDosen }}</div>
                    <div class="mt-2" style="font-size:0.78rem;opacity:0.8;">
                        <i class="bi bi-person-badge me-1"></i>
                        {{ $dosenAktif }} aktif mengajar
                    </div>
                </div>
                <i class="bi bi-person-badge-fill stat-icon"></i>
            </div>
        </div>
    </div>

    <!-- Mahasiswa Lulus -->
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card stat-card-orange">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">Mahasiswa Lulus</div>
                    <div class="stat-number">{{ $mahasiswaLulus }}</div>
                    <div class="mt-2" style="font-size:0.78rem;opacity:0.8;">
                        <i class="bi bi-award me-1"></i>Alumni
                    </div>
                </div>
                <i class="bi bi-award-fill stat-icon"></i>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Mahasiswa Terbaru + Tabel Dosen Terbaru -->
<div class="row g-4">
    <!-- Mahasiswa Terbaru -->
    <div class="col-lg-7">
        <div class="card card-akademik">
            <div class="card-header d-flex justify-content-between align-items-center py-3"
                 style="background:white;border-bottom:2px solid #F0F0F0;">
                <h6 class="mb-0 fw-bold">
                    <i class="bi bi-people-fill text-danger me-2"></i>Mahasiswa Terbaru
                </h6>
                <a href="{{ route('mahasiswa.index') }}" class="btn btn-sm btn-merah">
                    Lihat Semua
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-akademik mb-0">
                        <thead>
                            <tr>
                                <th>NIM</th>
                                <th>Nama</th>
                                <th>Jurusan</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse(\App\Models\Mahasiswa::latest()->take(5)->get() as $mhs)
                            <tr>
                                <td><code>{{ $mhs->nim }}</code></td>
                                <td>{{ $mhs->nama }}</td>
                                <td>{{ $mhs->jurusan }}</td>
                                <td>
                                    @if($mhs->status == 'aktif')
                                        <span class="badge-aktif">Aktif</span>
                                    @elseif($mhs->status == 'lulus')
                                        <span class="badge-lulus">Lulus</span>
                                    @else
                                        <span class="badge-nonaktif">Non-Aktif</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                    Belum ada data mahasiswa
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Dosen Terbaru -->
    <div class="col-lg-5">
        <div class="card card-akademik">
            <div class="card-header d-flex justify-content-between align-items-center py-3"
                 style="background:white;border-bottom:2px solid #F0F0F0;">
                <h6 class="mb-0 fw-bold">
                    <i class="bi bi-person-badge-fill text-danger me-2"></i>Dosen Aktif
                </h6>
                <a href="{{ route('dosen.index') }}" class="btn btn-sm btn-merah">
                    Lihat Semua
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-akademik mb-0">
                        <thead>
                            <tr>
                                <th>Nama Dosen</th>
                                <th>Prodi</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse(\App\Models\Dosen::where('status','aktif')->latest()->take(5)->get() as $dsn)
                            <tr>
                                <td>{{ $dsn->nama }}</td>
                                <td><small>{{ $dsn->prodi }}</small></td>
                                <td><span class="badge-aktif">Aktif</span></td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">
                                    <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                    Belum ada data dosen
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

@endsection