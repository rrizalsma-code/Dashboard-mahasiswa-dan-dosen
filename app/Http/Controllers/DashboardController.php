<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Dosen;

class DashboardController extends Controller
{
    public function index()
    {
        // Ambil data statistik dari database
        $totalMahasiswa = Mahasiswa::count();
        $mahasiswaAktif = Mahasiswa::where('status', 'aktif')->count();
        $mahasiswaLulus = Mahasiswa::where('status', 'lulus')->count();

        $totalDosen    = Dosen::count();
        $dosenAktif    = Dosen::where('status', 'aktif')->count();

        // Kirim data ke view
        return view('dashboard.index', compact(
            'totalMahasiswa',
            'mahasiswaAktif',
            'mahasiswaLulus',
            'totalDosen',
            'dosenAktif'
        ));
    }
}