<!DOCTYPE html>
<html>
<head>
    <title>Laporan Data Mahasiswa</title>
    <style>
        body { font-family: Arial, sans-serif; }
        h2 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid black; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>

    <h2>Laporan Data Akademik Mahasiswa</h2>
    
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>NIM</th>
                <th>Nama Lengkap</th>
                <th>Semester</th>
                <th>Program Studi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data_mahasiswa as $index => $mhs)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $mhs->nim }}</td>
                <td>{{ $mhs->nama }}</td>
                <td>{{ $mhs->semester }}</td>
                <td>{{ $mhs->prodi ? $mhs->prodi->nama_prodi : 'Belum Pilih Prodi' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>