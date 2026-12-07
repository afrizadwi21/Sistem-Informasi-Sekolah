<!DOCTYPE html>
<html>
<head>
    <title>Cetak Absensi</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 20px;
            background: #fff;
            color: #000;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #000;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #f5f5f5;
        }
        @media print {
            .no-print { display: none; }
            body { margin: 0; }
            #printAlert {
    transition: opacity 0.3s ease, transform 0.3s ease;
}
#printAlert:not(.hidden) {
    opacity: 1;
    transform: translateY(0);
}
#printAlert.hidden {
    opacity: 0;
    transform: translateY(-10px);
    pointer-events: none;
}
        }
    </style>
</head>
<body>
    <h2>Laporan Absensi Siswa</h2>
    <p class="text-center no-print">Dihasilkan pada: {{ now()->format('d M Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Tanggal</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($absensi as $index => $a)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $a->siswa?->nama ?? '–' }}</td>
                <td>{{ $a->kelas?->kelas ?? '–' }}</td>
                <td>{{ \Carbon\Carbon::parse($a->tanggal)->format('d/m/Y') }}</td>
                <td>{{ $a->status }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">Tidak ada data</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="no-print" style="margin-top: 30px; text-align: center;">
        <button onclick="window.print()" style="padding: 10px 20px; background: #4F46E5; color: white; border: none; border-radius: 6px; cursor: pointer;">
            Cetak Sekarang
        </button>
        <a href="javascript:window.close()" style="margin-left: 10px; padding: 10px 20px; background: #6B7280; color: white; text-decoration: none; border-radius: 6px;">
            Tutup
        </a>
    </div>
</body>
</html>