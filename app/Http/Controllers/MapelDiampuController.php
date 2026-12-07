<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Maped; 

class MapelDiampuController extends Controller
{
    public function Maped(Request $request)
    {
        $query = DB::table('Mapel_diampu')
            ->join('Guru', 'Mapel_diampu.id_guru', '=', 'Guru.id_guru')
            ->join('Kelas', 'Mapel_diampu.id_kelas', '=', 'Kelas.id_kelas')
            ->join('Mata_Pelajaran', 'Mapel_diampu.id_mapel', '=', 'Mata_Pelajaran.id_mapel')
            ->select(
                'Mapel_diampu.id_ampu',
                'Guru.nama as nama_guru',
                'Kelas.kelas as nama_kelas',
                'Mata_Pelajaran.nama_mapel'
            );

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('Guru.nama', 'LIKE', "%{$search}%")
                  ->orWhere('Mata_Pelajaran.nama_mapel', 'LIKE', "%{$search}%")
                  ->orWhere('Mapel_diampu.id_ampu', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('guru')) {
            $query->where('Mapel_diampu.id_guru', $request->guru);
        }

        if ($request->filled('kelas')) {
            $query->where('Mapel_diampu.id_kelas', $request->kelas);
        }

        $mapelDiampu = $query->orderBy('Mapel_diampu.id_ampu', 'ASC')->get();
        
        $ar_guru = DB::table('Guru')->get();
        $ar_kelas = DB::table('Kelas')->get();

        // Calculate counts
        $totalPengampu = DB::table('Mapel_diampu')->count();
        $totalGuru = DB::table('Guru')->count();

        return view('maped.Maped', compact('mapelDiampu', 'ar_guru', 'ar_kelas', 'totalPengampu', 'totalGuru'));
    }

    public function cariAjax(Request $request)
    {
        $query = DB::table('Mapel_diampu')
            ->join('Guru', 'Mapel_diampu.id_guru', '=', 'Guru.id_guru')
            ->join('Kelas', 'Mapel_diampu.id_kelas', '=', 'Kelas.id_kelas')
            ->join('Mata_Pelajaran', 'Mapel_diampu.id_mapel', '=', 'Mata_Pelajaran.id_mapel')
            ->select(
                'Mapel_diampu.id_ampu',
                'Guru.nama as nama_guru',
                'Kelas.kelas as nama_kelas',
                'Mata_Pelajaran.nama_mapel'
            );

        $search = trim($request->search ?? '');
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('Guru.nama', 'LIKE', "%{$search}%")
                  ->orWhere('Mata_Pelajaran.nama_mapel', 'LIKE', "%{$search}%")
                  ->orWhere('Mapel_diampu.id_ampu', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('guru')) {
            $query->where('Mapel_diampu.id_guru', $request->guru);
        }

        if ($request->filled('kelas')) {
            $query->where('Mapel_diampu.id_kelas', $request->kelas);
        }

        $mapelDiampu = $query->orderBy('Mapel_diampu.id_ampu', 'ASC')->get();

        return response()->json([
            'html' => view('maped.partials.maped-list', compact('mapelDiampu'))->render(),
            'counts' => [
                'totalPengampu' => DB::table('Mapel_diampu')->count(),
                'totalGuru' => DB::table('Guru')->count(),
            ]
        ]);
    }

    public function tambah()
    {
        $ar_guru = DB::table('Guru')->get();
    $ar_kelas = DB::table('Kelas')->get();
    $ar_mapel = DB::table('Mata_Pelajaran')->get();

    return view('maped.Tambahmaped', compact('ar_guru', 'ar_kelas', 'ar_mapel'));
    }

    public function store(Request $request)
    {
        $maped = new Maped();
        $maped->id_ampu = $request->id_ampu;
        $maped->id_guru = $request->id_guru;
        $maped->id_kelas = $request->id_kelas;
        $maped->id_mapel = $request->id_mapel;
        $maped->save();

        return redirect('/maped')->with('success', 'Data berhasil ditambahkan.');
    }
     public function hapus($id_ampu)
    {
        $maped = Maped::findOrFail($id_ampu); 
        $maped->delete();

        return redirect()->route('maped.Maped');
    }
    public function edit($id_ampu)
{
    $maped = Maped::findOrFail($id_ampu);
    $ar_guru = DB::table('Guru')->get();
    $ar_kelas = DB::table('Kelas')->get();
    $ar_mapel = DB::table('Mata_Pelajaran')->get();

    return view('maped.Editmaped', compact('maped', 'ar_guru', 'ar_kelas', 'ar_mapel'));
}

public function update(Request $request)
{
    $request->validate([
        'id_guru' => 'required|exists:Guru,id_guru',
        'id_kelas' => 'required|exists:Kelas,id_kelas',
        'id_mapel' => 'required|exists:Mata_Pelajaran,id_mapel',
    ]);

    $maped = Maped::findOrFail($request->id_edit);
    $maped->id_guru = $request->id_guru;
    $maped->id_kelas = $request->id_kelas;
    $maped->id_mapel = $request->id_mapel;
    $maped->save();

    return redirect()->route('maped.Maped')->with('success', 'Data pengampu berhasil diperbarui.');
}
}