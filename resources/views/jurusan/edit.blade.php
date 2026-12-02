<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ubah Jurusan</title>
</head>
<body>
    <h1>Ubah Data Jurusan</h1>

    <form action="{{ route('jurusan.update', $jurusan->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label>Kode Jurusan</label><br>
            <input type="text" name="code" value="{{ old('code', $jurusan->code) }}">
            @error('code') <p>{{ $message }}</p> @enderror
        </div>

        <div>
            <label>Nama Jurusan</label><br>
            <input type="text" name="nama" value="{{ old('nama', $jurusan->nama) }}">
            @error('nama') <p>{{ $message }}</p> @enderror
        </div>

        <div>
            <label>Jenjang</label><br>
            <select name="jenjang">
                <option value="">-- Pilih Jenjang --</option>
                @foreach (['S1', 'S2', 'S3'] as $j)
                    <option value="{{ $j }}"
                        {{ old('jenjang', $jurusan->jenjang) == $j ? 'selected' : '' }}>
                        {{ $j }}
                    </option>
                @endforeach
            </select>
            @error('jenjang') <p>{{ $message }}</p> @enderror
        </div>

        <div>
            <label>Akreditasi</label><br>
            <select name="akreditasi">
                <option value="">-- Pilih Akreditasi --</option>
                @foreach (['Unggul', 'Terakreditasi'] as $a)
                    <option value="{{ $a }}"
                        {{ old('akreditasi', $jurusan->akreditasi) == $a ? 'selected' : '' }}>
                        {{ $a }}
                    </option>
                @endforeach
            </select>
            @error('akreditasi') <p>{{ $message }}</p> @enderror
        </div>

        <div>
            <label>Keterangan</label><br>
            <textarea name="keterangan" rows="4" cols="40">{{ old('keterangan', $jurusan->keterangan) }}</textarea>
            @error('keterangan') <p>{{ $message }}</p> @enderror
        </div>

        <button type="submit">Simpan Perubahan</button>
        <a href="{{ route('jurusan.index') }}">Batal</a>
    </form>
</body>
</html>