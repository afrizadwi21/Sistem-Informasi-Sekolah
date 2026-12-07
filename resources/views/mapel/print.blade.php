<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Mata Pelajaran</title>
    <style>
        body { font-family: sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        h2 { text-align: center; }
        .footer { margin-top: 30px; text-align: right; }
    </style>
</head>
<body onload="window.print()">

    <h2>Laporan Data Mata Pelajaran</h2>
    <p>Tanggal Cetak: {{ date('d-m-Y') }}</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>ID Mapel</th>
                <th>Nama Mata Pelajaran</th>
                <th>Kategori</th>
            </tr>
        </thead>
        <tbody>
            @foreach($mapel as $index => $m)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $m->id_mapel }}</td>
                <td>{{ $m->nama_mapel }}</td>
                <td>{{ $m->kategori }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Mengetahui,</p>
        <br><br><br>
        <p>Kepala Sekolah</p>
    </div>

</body>
</html>
