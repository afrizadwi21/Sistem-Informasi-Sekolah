<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use App\Exports\GenericExport;
use App\Models\Siswa;
use App\Models\Mapel;
use App\Models\Absensi;
use App\Models\Nilai;
use App\Models\Berita;
use App\Models\Kelas;
use App\Models\Pengguna;
use Illuminate\Support\Facades\DB;

class ExportController extends Controller
{
    public function export($module, $format, Request $request)
    {
        // Restriction for Guru
        if (Auth::user()->role === 'Guru' && !in_array($module, ['absensi', 'nilai', 'berita'])) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengeksport modul ini.');
        }

        $data = [];
        $headings = [];
        $title = '';
        $search = $request->get('search');

        switch ($module) {
            case 'siswa':
                $title = 'Data Siswa';
                $headings = ['No', 'ID Siswa', 'NIS', 'Nama', 'Jenis Kelamin', 'Alamat'];
                $query = Siswa::orderBy('nama', 'ASC');
                if ($search) {
                    $query->where('nama', 'like', '%' . $search . '%')
                          ->orWhere('nis', 'like', '%' . $search . '%');
                }
                if ($request->has('gender') && $request->get('gender')) {
                    $query->where('jenis_kelamin', $request->get('gender'));
                }
                $records = $query->get();
                foreach ($records as $index => $row) {
                    $data[] = [
                        $index + 1,
                        $row->id_siswa,
                        $row->nis,
                        $row->nama,
                        $row->jenis_kelamin,
                        $row->alamat
                    ];
                }
                break;

            case 'guru':
                $title = 'Data Guru';
                $headings = ['No', 'ID Guru', 'NIP', 'Nama', 'Telepon', 'Email'];
                $query = Guru::orderBy('nama', 'ASC');
                if ($search) {
                    $query->where('nama', 'like', '%' . $search . '%')
                          ->orWhere('nip', 'like', '%' . $search . '%');
                }
                $records = $query->get();
                foreach ($records as $index => $row) {
                    $data[] = [
                        $index + 1,
                        $row->id_guru,
                        $row->nip,
                        $row->nama,
                        $row->telp,
                        $row->email
                    ];
                }
                break;

            case 'pengguna':
                $title = 'Data Pengguna';
                $headings = ['No', 'ID User', 'Username', 'Role', 'Nama Lengkap'];
                $query = Pengguna::with(['guru', 'siswa']);
                if ($search) {
                    $query->where('username', 'like', '%' . $search . '%');
                }
                if ($request->has('role') && $request->get('role')) {
                    $query->where('role', $request->get('role'));
                }
                $records = $query->get();
                foreach ($records as $index => $row) {
                    $namaLengkap = $row->username;
                    if ($row->role === 'Guru' && $row->guru) {
                        $namaLengkap = $row->guru->nama;
                    } elseif ($row->role === 'Siswa' && $row->siswa) {
                        $namaLengkap = $row->siswa->nama;
                    }

                    $data[] = [
                        $index + 1,
                        $row->id_user,
                        $row->username,
                        $row->role,
                        $namaLengkap
                    ];
                }
                break;

            case 'mapel':
                $title = 'Data Mata Pelajaran';
                $headings = ['No', 'ID Mata Pelajaran', 'Nama Mata Pelajaran', 'Kategori'];
                $query = DB::table('Mata_Pelajaran');
                if ($search) {
                    $query->where('nama_mapel', 'like', '%' . $search . '%');
                }
                if ($request->has('kategori') && $request->get('kategori')) {
                    $query->where('kategori', $request->get('kategori'));
                }
                $records = $query->get();
                foreach ($records as $index => $row) {
                    $data[] = [
                        $index + 1,
                        $row->id_mapel,
                        $row->nama_mapel,
                        $row->kategori
                    ];
                }
                break;

            case 'absensi':
                $title = 'Data Absensi';
                $headings = ['No', 'ID Absensi', 'Siswa', 'Kelas', 'Tanggal', 'Status'];
                $query = Absensi::with(['siswa', 'kelas'])->orderBy('tanggal', 'DESC');
                if ($search) {
                    $query->whereHas('siswa', function($q) use ($search) {
                        $q->where('nama', 'like', '%' . $search . '%');
                    });
                }
                if ($request->has('status') && $request->get('status')) {
                    $query->where('status', $request->get('status'));
                }
                if ($request->has('tanggal') && $request->get('tanggal')) {
                    $query->where('tanggal', $request->get('tanggal'));
                }
                $records = $query->get();
                foreach ($records as $index => $row) {
                    $data[] = [
                        $index + 1,
                        $row->id_absensi,
                        $row->siswa ? $row->siswa->nama : '-',
                        $row->kelas ? $row->kelas->kelas : '-',
                        $row->tanggal,
                        $row->status
                    ];
                }
                break;

            case 'nilai':
                $title = 'Data Nilai';
                $headings = ['No', 'ID Nilai', 'Siswa', 'Mata Pelajaran', 'UTS', 'UAS', 'Akhir'];
                $query = Nilai::with(['siswa', 'mapel']);
                if ($search) {
                    $query->whereHas('siswa', function($q) use ($search) {
                        $q->where('nama', 'like', '%' . $search . '%');
                    });
                }
                if ($request->has('mapel') && $request->get('mapel')) {
                    $query->where('id_mapel', $request->get('mapel'));
                }
                $records = $query->get();
                foreach ($records as $index => $row) {
                    $data[] = [
                        $index + 1,
                        $row->id_nilai,
                        $row->siswa ? $row->siswa->nama : '-',
                        $row->mapel ? $row->mapel->nama_mapel : '-',
                        $row->nilai_uts,
                        $row->nilai_uas,
                        $row->nilai_akhir
                    ];
                }
                break;

            case 'berita':
                $title = 'Data Berita';
                $headings = ['No', 'ID Berita', 'Admin/Penulis', 'Judul', 'Isi Berita', 'Tanggal Post'];
                $query = DB::table('Berita')
                    ->join('Guru', 'Berita.id_guru', '=', 'Guru.id_guru')
                    ->select('Berita.*', 'Guru.nama as admin_name');
                if ($search) {
                    $query->where('Berita.judul', 'like', '%' . $search . '%')
                          ->orWhere('Berita.isi', 'like', '%' . $search . '%');
                }
                $records = $query->get();
                foreach ($records as $index => $row) {
                    $data[] = [
                        $index + 1,
                        $row->id_berita,
                        $row->admin_name,
                        $row->judul,
                        $row->isi,
                        $row->tanggal_post
                    ];
                }
                break;

            case 'kelas':
                $title = 'Data Kelas';
                $headings = ['No', 'ID Kelas', 'Nama Kelas', 'Jurusan'];
                $query = DB::table('Kelas');
                if ($search) {
                    $query->where('kelas', 'like', '%' . $search . '%')
                          ->orWhere('jurusan', 'like', '%' . $search . '%');
                }
                $records = $query->get();
                foreach ($records as $index => $row) {
                    $data[] = [
                        $index + 1,
                        $row->id_kelas,
                        $row->kelas,
                        $row->jurusan
                    ];
                }
                break;

            case 'maped':
                $title = 'Data Mapel Diampu';
                $headings = ['No', 'ID Ampu', 'Nama Guru', 'Kelas', 'Mata Pelajaran'];
                $dbQuery = DB::table('Mapel_diampu')
                    ->join('Guru', 'Mapel_diampu.id_guru', '=', 'Guru.id_guru')
                    ->join('Kelas', 'Mapel_diampu.id_kelas', '=', 'Kelas.id_kelas')
                    ->join('Mata_Pelajaran', 'Mapel_diampu.id_mapel', '=', 'Mata_Pelajaran.id_mapel')
                    ->select('Mapel_diampu.id_ampu', 'Guru.nama as nama_guru', 'Kelas.kelas as nama_kelas', 'Mata_Pelajaran.nama_mapel');
                
                if ($search) {
                    $dbQuery->where(function($q) use ($search) {
                        $q->where('Guru.nama', 'like', '%' . $search . '%')
                           ->orWhere('Mata_Pelajaran.nama_mapel', 'like', '%' . $search . '%');
                    });
                }
                if ($request->has('guru') && $request->get('guru')) {
                    $dbQuery->where('Mapel_diampu.id_guru', $request->get('guru'));
                }
                if ($request->has('kelas') && $request->get('kelas')) {
                    $dbQuery->where('Mapel_diampu.id_kelas', $request->get('kelas'));
                }
                
                $records = $dbQuery->get();
                foreach ($records as $index => $row) {
                    $data[] = [
                        $index + 1,
                        $row->id_ampu,
                        $row->nama_guru,
                        $row->nama_kelas,
                        $row->nama_mapel
                    ];
                }
                break;

            default:
                abort(404, 'Modul tidak ditemukan');
        }

        $filename = 'Export_' . ucfirst($module) . '_' . date('Ymd_His');

        if ($format === 'excel') {
            return Excel::download(new GenericExport($data, $headings), $filename . '.xlsx');
        } elseif ($format === 'csv') {
            return Excel::download(new GenericExport($data, $headings), $filename . '.csv', \Maatwebsite\Excel\Excel::CSV);
        } elseif ($format === 'pdf') {
            $pdf = Pdf::loadView('exports.pdf', [
                'title' => $title,
                'headings' => $headings,
                'data' => $data
            ]);
            $pdf->setPaper('a4', 'landscape');
            return $pdf->download($filename . '.pdf');
        }

        abort(400, 'Format tidak didukung');
    }
}
