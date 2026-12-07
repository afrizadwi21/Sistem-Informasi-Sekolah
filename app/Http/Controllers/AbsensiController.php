<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absensi;
use App\Models\Siswa;
use App\Models\Kelas;

class AbsensiController extends Controller
{
    public function Absensi(Request $request)
    {
        $query = Absensi::with('siswa', 'kelas');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('siswa', function($q) use ($search) {
                $q->where('nama', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('kelas')) {
            $query->where('id_kelas', $request->kelas);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('tanggal')) {
            $query->where('tanggal', $request->tanggal);
        }

        $absensi = $query->orderBy('tanggal', 'desc')->get();
        $stats = $this->getStats($request);
        $weeklyData = $this->getWeeklyChartContent($request);
        $kelasList = Kelas::all();

        return view('absensi.Absensi', array_merge($stats, [
            'absensi' => $absensi,
            'weeklyData' => $weeklyData,
            'kelasList' => $kelasList
        ]));
    }

    public function cariAjax(Request $request)
    {
        $query = Absensi::with('siswa', 'kelas');
        $search = trim($request->search ?? '');

        if ($search !== '') {
            $date = null;
            $formats = ['Y-m-d', 'd/m/Y', 'd-m-Y'];

            foreach ($formats as $format) {
                $parsed = \DateTime::createFromFormat($format, $search);
                if ($parsed && $parsed->format($format) === $search) {
                    $date = $parsed->format('Y-m-d');
                    break;
                }
            }

            if ($date) {
                $query->where('tanggal', $date);
            } else {
                $query->where(function ($q) use ($search) {
                    $q->whereHas('siswa', fn($s) => $s->where('nama', 'LIKE', "%{$search}%"))
                      ->orWhereHas('kelas', fn($k) => $k->where('kelas', 'LIKE', "%{$search}%"));
                });
            }
        }

        if ($request->filled('kelas')) {
            $query->where('id_kelas', $request->kelas);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $absensi = $query->orderBy('tanggal', 'desc')->get();

        return response()->json([
            'html' => view('absensi.partials.absensi-list', compact('absensi'))->render(),
            'counts' => $this->getStats($request),
            'weeklyData' => $this->getWeeklyChartContent($request)
        ]);
    }

    private function getStats($request)
    {
        $today = date('Y-m-d');
        $baseQuery = Absensi::query();
        
        if ($request->filled('kelas')) {
            $baseQuery->where('id_kelas', $request->kelas);
        }

        return [
            'totalStudents' => Siswa::count(),
            'presentToday' => (clone $baseQuery)->where('tanggal', $today)->where('status', 'Hadir')->count(),
            'absentToday' => (clone $baseQuery)->where('tanggal', $today)->where('status', 'Alpha')->count(),
            'onLeaveToday' => (clone $baseQuery)->where('tanggal', $today)->where('status', 'Izin')->count(),
        ];
    }

    private function getWeeklyChartContent($request)
    {
        $weeklyData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-{$i} days"));
            $baseQuery = Absensi::where('tanggal', $date);
            
            if ($request->filled('kelas')) {
                $baseQuery->where('id_kelas', $request->kelas);
            }

            $weeklyData[] = [
                'date' => date('D', strtotime($date)),
                'hadir' => (clone $baseQuery)->where('status', 'Hadir')->count(),
                'sakit' => (clone $baseQuery)->where('status', 'Sakit')->count(),
                'izin' => (clone $baseQuery)->where('status', 'Izin')->count(),
                'alpha' => (clone $baseQuery)->where('status', 'Alpha')->count(),
            ];
        }
        return $weeklyData;
    }

    public function print(Request $request)
    {
        $query = Absensi::with('siswa', 'kelas');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('siswa', function($q) use ($search) {
                $q->where('nama', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('kelas')) {
            $query->where('id_kelas', $request->kelas);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $absensi = $query->orderBy('tanggal', 'desc')->get();

        return view('absensi.print', compact('absensi'));
    }

    public function tambah()
    {
        $siswa = Siswa::all();
        $kelas = Kelas::all();
        return view('absensi.tambah', compact('siswa', 'kelas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_siswa' => 'required|exists:Siswa,id_siswa',
            'id_kelas' => 'required|exists:Kelas,id_kelas',
            'tanggal'  => 'required|date',
            'status'   => 'required|in:Hadir,Sakit,Izin,Alpha',
        ]);

        Absensi::create($request->only(['id_siswa', 'id_kelas', 'tanggal', 'status']));

        return redirect()->route('absensi.Absensi')->with('success', 'Data absensi berhasil ditambahkan.');
    }

    public function hapus($id_absensi)
    {
        $absensi = Absensi::findOrFail($id_absensi);
        $absensi->delete();
        return redirect()->route('absensi.Absensi')->with('success', 'Data absensi berhasil dihapus.');
    }

    public function edit($id_absensi)
    {
        $absensi = Absensi::findOrFail($id_absensi);
        $siswa = Siswa::all();
        $kelas = Kelas::all();
        return view('absensi.Editabsensi', compact('absensi', 'siswa', 'kelas'));
    }

    public function update(Request $request)
{
    $request->validate([
        'id_siswa' => 'required|exists:Siswa,id_siswa',
        'id_kelas' => 'required|exists:Kelas,id_kelas',
        'tanggal'  => 'required|date',
        'status'   => 'required|in:Hadir,Sakit,Izin,Alpha',
    ]);

    $absensi = Absensi::findOrFail($request->id_edit);
    $absensi->update($request->only(['id_siswa', 'id_kelas', 'tanggal', 'status']));

    return redirect()->route('absensi.Absensi')->with('success', 'Data absensi berhasil diperbarui.');
}
}