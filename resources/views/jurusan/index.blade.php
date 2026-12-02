<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Jurusan</title>
</head>
<body>
    <h1>Data Jurusan</h1>

    @if (session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Jurusan</th>
                <th>Nama Jurusan</th>
                <th>Jenjang</th>
                <th>Akreditasi</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($jurusans as $jurusan)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $jurusan->code }}</td>
                <td>{{ $jurusan->nama }}</td>
                <td>{{ $jurusan->jenjang }}</td>
                <td>{{ $jurusan->akreditasi }}</td>
                <td>{{ $jurusan->keterangan }}</td>
                <td><a href="{{ route('jurusan.edit', $jurusan->id) }}">Ubah</a></td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <p>Jumlah data jurusan: {{ $jurusans->count() }}</p>
</body>
</html>