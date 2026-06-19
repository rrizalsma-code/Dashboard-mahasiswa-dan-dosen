<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use Illuminate\Http\Request;

class DosenController extends Controller
{
    public function index()
    {
        $dosens = Dosen::latest()->paginate(10);
        return view('dosen.index', compact('dosens'));
    }

    public function create()
    {
        return view('dosen.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nidn'    => 'required|string|max:20|unique:dosens,nidn',
            'nama'    => 'required|string|max:100',
            'email'   => 'required|email|max:100|unique:dosens,email',
            'prodi'   => 'required|string|max:100',
            'jabatan' => 'required|string|max:100',
            'status'  => 'required|in:aktif,non-aktif',
        ], [
            'nidn.required'    => 'NIDN wajib diisi.',
            'nidn.unique'      => 'NIDN sudah terdaftar.',
            'nama.required'    => 'Nama wajib diisi.',
            'email.required'   => 'Email wajib diisi.',
            'email.unique'     => 'Email sudah terdaftar.',
            'prodi.required'   => 'Program studi wajib diisi.',
            'jabatan.required' => 'Jabatan wajib diisi.',
        ]);

        Dosen::create($request->all());

        return redirect()->route('dosen.index')
                         ->with('success', 'Data dosen berhasil ditambahkan!');
    }

    public function edit(Dosen $dosen)
    {
        return view('dosen.edit', compact('dosen'));
    }

    public function update(Request $request, Dosen $dosen)
    {
        $request->validate([
            'nidn'    => 'required|string|max:20|unique:dosens,nidn,' . $dosen->id,
            'nama'    => 'required|string|max:100',
            'email'   => 'required|email|max:100|unique:dosens,email,' . $dosen->id,
            'prodi'   => 'required|string|max:100',
            'jabatan' => 'required|string|max:100',
            'status'  => 'required|in:aktif,non-aktif',
        ]);

        $dosen->update($request->all());

        return redirect()->route('dosen.index')
                         ->with('success', 'Data dosen berhasil diperbarui!');
    }

    public function destroy(Dosen $dosen)
    {
        $dosen->delete();

        return redirect()->route('dosen.index')
                         ->with('success', 'Data dosen berhasil dihapus!');
    }
}