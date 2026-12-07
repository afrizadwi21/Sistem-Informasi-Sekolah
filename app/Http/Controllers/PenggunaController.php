<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengguna;
use App\Models\Guru;
use App\Models\Siswa;
use Illuminate\Support\Facades\Hash;

class PenggunaController extends Controller
{
    public function index()
    {
        $pengguna = Pengguna::all();
        
        $stats = [
            'admin' => Pengguna::where('role', 'Admin')->count(),
            'guru' => Pengguna::where('role', 'Guru')->count(),
            'siswa' => Pengguna::where('role', 'Siswa')->count(),
        ];
        
        return view('pengguna.Pengguna', compact('pengguna', 'stats'));
    }

    public function tambah()
    {
        $guru = Guru::all();
        $siswa = Siswa::all();
        return view('pengguna.TambahPengguna', compact('guru', 'siswa'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|unique:pengguna,username',
            'password' => 'required',
            'role' => 'required|in:Admin,Guru,Siswa',
            'id_guru' => 'nullable|exists:guru,id_guru',
            'id_siswa' => 'nullable|exists:siswa,id_siswa',
        ], [
            'username.unique' => 'Username sudah digunakan.',
            'password.min' => 'Password minimal harus 6 karakter.',
        ]);

        Pengguna::create([
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'id_guru' => $request->role === 'Guru' ? $request->id_guru : null,
            'id_siswa' => $request->role === 'Siswa' ? $request->id_siswa : null,
        ]);

        return redirect()->route('pengguna.index')->with('success', 'Pengguna berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $pengguna = Pengguna::findOrFail($id);
        $guru = Guru::all();
        $siswa = Siswa::all();
        return view('pengguna.EditPengguna', compact('pengguna', 'guru', 'siswa'));
    }

    public function update(Request $request)
    {
        $pengguna = Pengguna::findOrFail($request->id_user);

        $request->validate([
            'username' => 'required|unique:pengguna,username,' . $pengguna->id_user . ',id_user',
            'password' => 'nullable',
            'role' => 'required|in:Admin,Guru,Siswa',
            'id_guru' => 'nullable|exists:guru,id_guru',
            'id_siswa' => 'nullable|exists:siswa,id_siswa',
        ]);

        $data = [
            'username' => $request->username,
            'role' => $request->role,
            'id_guru' => $request->role === 'Guru' ? $request->id_guru : null,
            'id_siswa' => $request->role === 'Siswa' ? $request->id_siswa : null,
        ];

        // Only update password if provided
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $pengguna->update($data);

        return redirect()->route('pengguna.index')->with('success', 'Pengguna berhasil diupdate!');
    }

    public function hapus($id)
    {
        $pengguna = Pengguna::findOrFail($id);
        $pengguna->delete();

        return redirect()->route('pengguna.index')->with('success', 'Pengguna berhasil dihapus!');
    }

    public function cariAjax(Request $request)
    {
        $search = $request->get('search', '');
        $role = $request->get('role', '');

        $query = Pengguna::query();

        if ($search) {
            $query->where('username', 'like', '%' . $search . '%');
        }

        if ($role) {
            $query->where('role', $role);
        }

        $pengguna = $query->get();
        
        $stats = [
            'admin' => $query->where('role', 'Admin')->count(),
            'guru' => $query->where('role', 'Guru')->count(),
            'siswa' => $query->where('role', 'Siswa')->count(),
        ];

        $html = view('pengguna.partials.pengguna-list', compact('pengguna'))->render();

        return response()->json([
            'html' => $html,
            'stats' => $stats
        ]);
    }
}
