<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Mapel; // Import model

class MapelController extends Controller
{
    public function Mapel(Request $request)
    {
        $query = Mapel::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('nama_mapel', 'LIKE', "%{$search}%")
                  ->orWhere('id_mapel', 'LIKE', "%{$search}%");
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $mapel = $query->orderBy('id_mapel', 'ASC')->get();

        // Calculate counts
        $totalWajib = Mapel::where('kategori', 'Wajib')->count();
        $totalPilihan = Mapel::where('kategori', 'Pilihan')->count();

        return view('mapel.Mapel', compact('mapel', 'totalWajib', 'totalPilihan'));
    }

    public function tambah()
    {
        return view('mapel.Tambahmapel');
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_mapel' => 'required|string|max:255|unique:Mata_Pelajaran,id_mapel',
            'nama_mapel' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
        ]);

        $mapel = new Mapel();
        $mapel->id_mapel = $request->id_mapel;
        $mapel->nama_mapel = $request->nama_mapel;
        $mapel->kategori = $request->kategori;
        $mapel->save();

        return redirect()->route('mapel.Mapel')->with('success', 'Mata Pelajaran berhasil ditambahkan.');
    }

    public function hapus($id_mapel)
    {
        $mapel = Mapel::findOrFail($id_mapel);
        $mapel->delete(); 

        return redirect()->route('mapel.Mapel')->with('success', 'Mata Pelajaran berhasil dihapus.');
    }

    public function edit($id_mapel)
    {
        $mapel = Mapel::findOrFail($id_mapel);
        return view('mapel.Editmapel', compact('mapel'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'id_mapel' => 'required|string|max:255',
            'nama_mapel' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
        ]);

        $mapel = Mapel::findOrFail($request->id_edit);
        
        if ($mapel->id_mapel != $request->id_mapel) {
             if (Mapel::where('id_mapel', $request->id_mapel)->exists()) {
                 return back()->withErrors(['id_mapel' => 'ID Mapel sudah digunakan.']);
             }
        }

        $mapel->id_mapel = $request->id_mapel;
        $mapel->nama_mapel = $request->nama_mapel;
        $mapel->kategori = $request->kategori;
        $mapel->save();

        return redirect()->route('mapel.Mapel')->with('success', 'Data mata pelajaran berhasil diperbarui.');
    }

    public function print(Request $request)
    {
        $query = Mapel::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('nama_mapel', 'LIKE', "%{$search}%")
                  ->orWhere('id_mapel', 'LIKE', "%{$search}%");
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $mapel = $query->orderBy('id_mapel', 'ASC')->get();

        return view('mapel.print', compact('mapel'));
    }
    public function cariAjax(Request $request)
    {
        $query = Mapel::query();
        $search = trim($request->search ?? '');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama_mapel', 'LIKE', "%{$search}%")
                  ->orWhere('id_mapel', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $mapel = $query->orderBy('id_mapel', 'ASC')->get();

        return response()->json([
            'html' => view('mapel.partials.mapel-list', compact('mapel'))->render(),
            'counts' => [
                'totalWajib' => Mapel::where('kategori', 'Wajib')->count(),
                'totalPilihan' => Mapel::where('kategori', 'Pilihan')->count(),
            ]
        ]);
    }
}