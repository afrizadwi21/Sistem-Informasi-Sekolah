<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Nilai;
use App\Models\Siswa;
use App\Models\Mapel;

class NilaiController extends Controller
{
    public function Nilai(Request $request)
    {
        $query = Nilai::with(['siswa', 'mapel']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('siswa', function ($q) use ($search) {
                $q->where('nama', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('mapel')) {
            $query->where('id_mapel', $request->mapel);
        }

        $nilai = $query->get();
        $mapelList = Mapel::all();

        // Calculate statistics for the current results
        $lulusList = $nilai->where('nilai_akhir', '>=', 75)->pluck('siswa.nama')->unique()->values();
        $tidakLulusList = $nilai->where('nilai_akhir', '<', 75)->pluck('siswa.nama')->unique()->values();

        return view('nilai.Nilai', compact('nilai', 'mapelList', 'lulusList', 'tidakLulusList'));
    }

    public function cariAjax(Request $request)
    {
        $query = Nilai::with(['siswa', 'mapel']);
        $search = $request->search;

        if ($request->filled('search')) {
            $query->whereHas('siswa', function ($q) use ($search) {
                $q->where('nama', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('mapel')) {
            $query->where('id_mapel', $request->mapel);
        }

        $nilai = $query->get();

        return response()->json([
            'html' => view('nilai.partials.nilai-list', compact('nilai'))->render(),
            'stats' => [
                'lulus' => $nilai->where('nilai_akhir', '>=', 75)->pluck('siswa.nama')->unique()->values(),
                'tidakLulus' => $nilai->where('nilai_akhir', '<', 75)->pluck('siswa.nama')->unique()->values(),
            ]
        ]);
    }

    public function tambah()
    {
        $ar_siswa = Siswa::all();
        $ar_mapel = Mapel::all();
        return view('nilai.Tambahnilai', compact('ar_siswa', 'ar_mapel'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_siswa' => 'required|exists:Siswa,id_siswa',
            'id_mapel' => 'required|exists:Mata_Pelajaran,id_mapel',
            'nilai_uts' => 'required|numeric|min:0|max:100',
            'nilai_uas' => 'required|numeric|min:0|max:100',
            'nilai_akhir' => 'required|numeric|min:0|max:100',
        ]);

        Nilai::create([
            'id_siswa' => $request->id_siswa,
            'id_mapel' => $request->id_mapel,
            'nilai_uts' => $request->nilai_uts,
            'nilai_uas' => $request->nilai_uas,
            'nilai_akhir' => $request->nilai_akhir,
        ]);

        return redirect()->route('nilai.Nilai')->with('success', 'Data nilai berhasil ditambahkan.');
    }

    public function hapus($id_nilai)
    {
        Nilai::where('id_nilai', $id_nilai)->delete();
        return redirect()->route('nilai.Nilai')->with('success', 'Data nilai berhasil dihapus.');
    }

    public function edit($id_nilai)
    {
        $nilai = Nilai::findOrFail($id_nilai);
        $siswa = Siswa::all();
        $mapel = Mapel::all();
        return view('nilai.Editnilai', compact('nilai', 'siswa', 'mapel'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'id_siswa' => 'required|exists:Siswa,id_siswa',
            'id_mapel' => 'required|exists:Mata_Pelajaran,id_mapel',
            'nilai_uts' => 'required|numeric|min:0|max:100',
            'nilai_uas' => 'required|numeric|min:0|max:100',
            'nilai_akhir' => 'required|numeric|min:0|max:100',
        ]);

        $nilai = Nilai::findOrFail($request->id_edit);
        $nilai->update([
            'id_siswa' => $request->id_siswa,
            'id_mapel' => $request->id_mapel,
            'nilai_uts' => $request->nilai_uts,
            'nilai_uas' => $request->nilai_uas,
            'nilai_akhir' => $request->nilai_akhir,
        ]);

        return redirect()->route('nilai.Nilai')->with('success', 'Data nilai berhasil diperbarui.');
    }
}