<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Siswa; 
class SiswaController extends Controller
{
    public function siswa(Request $request)
    {
        $query = Siswa::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama', 'LIKE', "%{$search}%")
                  ->orWhere('nis', 'LIKE', "%{$search}%")
                  ->orWhere('id_siswa', 'LIKE', "%{$search}%")
                  ->orWhere('alamat', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('gender')) {
            $query->where('jenis_kelamin', $request->gender);
        }

        $siswa = $query->orderBy('nama', 'ASC')->get();

        // Calculate statistics
        $maleList = Siswa::where('jenis_kelamin', 'Laki-laki')->pluck('nama')->toArray();
        $femaleList = Siswa::where('jenis_kelamin', 'Perempuan')->pluck('nama')->toArray();

        return view('siswa.siswa', compact('siswa', 'maleList', 'femaleList'));
    }

    public function cariAjax(Request $request)
    {
        $query = Siswa::query();
        $search = $request->search;

        if ($request->filled('search')) {
            $query->where(function($q) use ($search) {
                $q->where('nama', 'LIKE', "%{$search}%")
                  ->orWhere('nis', 'LIKE', "%{$search}%")
                  ->orWhere('id_siswa', 'LIKE', "%{$search}%")
                  ->orWhere('alamat', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('gender')) {
            $query->where('jenis_kelamin', $request->gender);
        }

        $siswa = $query->orderBy('nama', 'ASC')->get();

        return response()->json([
            'html' => view('siswa.partials.siswa-list', compact('siswa'))->render(),
            'stats' => [
                'male' => Siswa::where('jenis_kelamin', 'Laki-laki')->pluck('nama')->toArray(),
                'female' => Siswa::where('jenis_kelamin', 'Perempuan')->pluck('nama')->toArray(),
            ]
        ]);
    }

    public function tambah()
    {
        return view('siswa.TambahSiswa'); 
    }

    public function store(Request $request)
    {
        $siswa = new Siswa(); 
        $siswa->id_siswa = $request->id_siswa;
        $siswa->nis = $request->nis;
        $siswa->nama = $request->nama;
        $siswa->jenis_kelamin = $request->jenis_kelamin;
        $siswa->alamat = $request->alamat;
        $siswa->foto = $request->foto;
        $siswa->save();

        return redirect()->route('siswa.siswa')->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function hapus($id_siswa)
    {
        $siswa = Siswa::findOrFail($id_siswa); 
        $siswa->delete();

        return redirect()->route('siswa.siswa')->with('success', 'Data siswa berhasil dihapus.');
    }
    public function edit($id_siswa)
{
    $siswa = Siswa::findOrFail($id_siswa);
    return view('siswa.Editsiswa', compact('siswa'));
}

public function update(Request $request)
{
    $request->validate([
        'id_siswa'      => 'required|exists:Siswa,id_siswa',
        'nis'           => 'required|string|max:20',
        'nama'          => 'required|string|max:100',
        'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
        'alamat'        => 'nullable|string',
        'foto'          => 'nullable|url',
    ]);

    $siswa = Siswa::findOrFail($request->id_siswa);
    $siswa->nis = $request->nis;
    $siswa->nama = $request->nama;
    $siswa->jenis_kelamin = $request->jenis_kelamin;
    $siswa->alamat = $request->alamat;
    $siswa->foto = $request->foto;
    $siswa->save();

    return redirect()->route('siswa.siswa')->with('success', 'Data siswa berhasil diperbarui.');
}
}