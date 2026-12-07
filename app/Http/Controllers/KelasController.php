<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Kelas;

class KelasController extends Controller
{
   public function Kelas(Request $request)
{
    $query = Kelas::query();

    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function ($q) use ($search) {
            $q->where('kelas', 'LIKE', "%{$search}%")
              ->orWhere('jurusan', 'LIKE', "%{$search}%");
        });
    }

    $kelas = $query->orderBy('id_kelas', 'ASC')->get();

    if ($request->ajax()) {
        return view('kelas.partials.kelas-list', compact('kelas'))->render();
    }

    return view('kelas.Kelas', compact('kelas'));
}
     public function tambah()
    {
        return view('kelas/TambahKelas',[]);
    }

     public function store(Request $request)
    {
        $kelas = new \App\Models\Kelas;
        $kelas->jurusan = $request->jurusan;
        $kelas->kelas = $request->kelas;
        $kelas->save();
        return redirect('/kelas')->with('success', 'Data kelas berhasil ditambahkan.');
    }
     public function hapus($id_kelas)
    {
        $kelas = Kelas::findOrFail($id_kelas); 
        $kelas->delete();

        return redirect()->route('kelas.Kelas')->with('success', 'Data kelas berhasil dihapus.');
    }
    public function edit($id_kelas)
{
    $kelas = Kelas::findOrFail($id_kelas);
    return view('kelas.Editkelas', compact('kelas'));
}

public function update(Request $request)
{
    $request->validate([
        'jurusan'  => 'required|string|max:100',
        'kelas'    => 'required|string|max:50',
    ]);

    $kelas = Kelas::findOrFail($request->id_edit);
    $kelas->id_kelas = $request->id_kelas;
    $kelas->jurusan = $request->jurusan;
    $kelas->kelas = $request->kelas;
    $kelas->save();

    return redirect()->route('kelas.Kelas')->with('success', 'Data kelas berhasil diperbarui.');
}
}