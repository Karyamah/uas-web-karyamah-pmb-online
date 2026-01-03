<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Statistik Mahasiswa PDF</title>
    <style>
        body { font-family: sans-serif; font-size: 14px; }
        h2 { color: #4F46E5; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color: #f3f4f6; }
    </style>
</head>
<body>
    <h2>📊 Statistik Mahasiswa</h2>

    <p><strong>Total Mahasiswa:</strong> {{ \App\Models\Mahasiswa::count() }}</p>
    <p><strong>Jumlah Prodi:</strong> {{ \App\Models\Prodi::count() }}</p>
    <p><strong>Jumlah Dosen:</strong> {{ \App\Models\Dosen::count() }}</p>

    <h3>Jumlah Mahasiswa per Angkatan</h3>
    <table>
        <tr><th>Angkatan</th><th>Total</th></tr>
        @foreach($angkatanStat as $a)
            <tr><td>{{ $a->angkatan }}</td><td>{{ $a->total }}</td></tr>
        @endforeach
    </table>

    <h3>Jumlah Mahasiswa per Prodi</h3>
    <table>
        <tr><th>Prodi</th><th>Total</th></tr>
        @foreach($prodiStat as $p)
            <tr><td>{{ $p->prodi->nama_prodi }}</td><td>{{ $p->total }}</td></tr>
        @endforeach
    </table>

    <h3>Jumlah Mahasiswa per Dosen</h3>
    <table>
        <tr><th>Dosen</th><th>Total</th></tr>
        @foreach($dosenStat as $d)
            <tr><td>{{ $d->dosen->nama }}</td><td>{{ $d->total }}</td></tr>
        @endforeach
    </table>
</body>
</html>