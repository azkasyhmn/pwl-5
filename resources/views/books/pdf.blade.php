<!DOCTYPE html>
<html>
<head>
    <title>Data Siswa</title>
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid black; padding: 8px; text-align: left; }
    </style>
</head>
<body>
    <h2>Daftar Siswa</h2>
    <table>
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Penulis</th>
            <th>Tahun Terbit</th>
            <th>Penerbit</th>
            <th>Kota</th>
            <th>Sampul</th>
        </tr>
        @foreach($buku as $b)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $b->title }}</td>
            <td>{{ $b->author }}</td>
            <td>{{ $b->year }}</td>
            <td>{{ $b->publisher }}</td>
            <td>{{ $b->city }}</td>
            <td>{{ $b->cover }}</td>
        </tr>
        @endforeach
    </table>
</body>
</html>