<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BeritaController extends Controller
{
    public function Berita(Request $request)
{
    $query = DB::table('Berita')
        ->join('Guru', 'Berita.id_guru', '=', 'Guru.id_guru')
        ->select(
            'Berita.id_berita as id_berita',
            'Berita.id_guru',
            'Guru.nama as nama',        
            'Berita.judul',
            'Berita.isi',
            'Berita.tanggal_post'
        );

    if ($request->filled('search')) {
        $search = '%' . $request->search . '%';
        $query->where(function($q) use ($search) {
            $q->where('Berita.judul', 'LIKE', $search)
              ->orWhere('Berita.isi', 'LIKE', $search);
        });
    }

    $berita = $query->orderBy('tanggal_post', 'DESC')->get();

    if ($request->ajax()) {
        return view('berita.partials.berita-list', compact('berita'))->render();
    }

    return view('berita.Berita', compact('berita'));
}

    public function tambah()
    {
        $ar_guru = DB::table('Guru')->get();
        return view('berita.TambahBerita', compact('ar_guru'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_guru' => 'required|exists:Guru,id_guru',
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'tanggal_post' => 'required|date',
        ]);

        DB::table('Berita')->insert([
            'id_berita' => $request->id_berita,
            'id_guru' => $request->id_guru,
            'judul' => $request->judul,
            'isi' => $request->isi,
            'tanggal_post' => $request->tanggal_post,
        ]);

        return redirect('/berita')->with('success', 'Berita berhasil ditambahkan.');
    }

    public function hapus($id_berita)
    {
        DB::table('Berita')->where('id_berita', $id_berita)->delete();
        return redirect()->route('berita.Berita')->with('success', 'Berita berhasil dihapus.');
    }
    public function edit($id_berita)
{
    $berita = DB::table('Berita')->where('id_berita', $id_berita)->first();
    $ar_guru = DB::table('Guru')->get();
    return view('berita.Editberita', compact('berita', 'ar_guru'));
}

public function update(Request $request)
{
    $request->validate([
        'id_guru' => 'required|exists:Guru,id_guru',
        'judul' => 'required|string|max:255',
        'isi' => 'required|string',
        'tanggal_post' => 'required|date',
    ]);

    DB::table('Berita')
        ->where('id_berita', $request->id_edit)
        ->update([
            'id_guru' => $request->id_guru,
            'judul' => $request->judul,
            'isi' => $request->isi,
            'tanggal_post' => $request->tanggal_post,
        ]);

    return redirect()->route('berita.Berita')->with('success', 'Berita berhasil diperbarui.');
}
}