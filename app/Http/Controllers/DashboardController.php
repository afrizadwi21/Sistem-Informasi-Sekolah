<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Mapel;
use App\Models\Kelas;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        $stats = [
            'siswa' => Siswa::count(),
            'guru' => Guru::count(),
            'mapel' => Mapel::count(),
            'kelas' => Kelas::count(),
        ];

        return view('dashboard', compact('user', 'stats'));
    }
}
