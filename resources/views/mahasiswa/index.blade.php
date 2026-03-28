<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>
<body>

<div class="container">
    <h2>Form Input Data Mahasiswa</h2>
    
    @if(session('sukses'))
        <p class="sukses">{{ session('sukses') }}</p>
    @endif

    @if($errors->any())
        <p class="error">{{ $errors->first() }}</p>
    @endif

    <form action="/" method="POST">
        @csrf <div class="form-group">
            <label for="nim">NIM:</label>
            <input type="text" id="nim" name="nim" required placeholder="Masukkan NIM" value="{{ old('nim') }}">
        </div>
        <div class="form-group">
            <label for="nama">Nama:</label>
            <input type="text" id="nama" name="nama" required placeholder="Masukkan Nama Lengkap" value="{{ old('nama') }}">
        </div>
        <div class="form-group">
            <label for="fakultas">Fakultas:</label>
            <input type="text" id="fakultas" name="fakultas" required placeholder="Masukkan Fakultas" value="{{ old('fakultas') }}">
        </div>
        <div class="form-group">
            <label for="jurusan">Jurusan:</label>
            <input type="text" id="jurusan" name="jurusan" required placeholder="Masukkan Jurusan" value="{{ old('jurusan') }}">
        </div>
        <div class="form-group">
            <label>Jenis Kelamin:</label>
            <div class="radio-group">
                <input type="radio" id="pria" name="kelamin" value="L" required {{ old('kelamin') == 'L' ? 'checked' : '' }}>
                <label for="pria" style="display:inline;">Laki-laki (L)</label>
                &nbsp;&nbsp;&nbsp;
                <input type="radio" id="wanita" name="kelamin" value="P" required {{ old('kelamin') == 'P' ? 'checked' : '' }}>
                <label for="wanita" style="display:inline;">Perempuan (P)</label>
            </div>
        </div>
        <button type="submit" name="submit">Simpan</button>
    </form>

    <h2>Daftar Mahasiswa</h2>
    <table>
        <thead>
            <tr>
                <th>NIM</th>
                <th>Nama</th>
                <th>Fakultas</th>
                <th>Jurusan</th>
                <th>Kelamin</th>
            </tr>
        </thead>
        <tbody>
            @forelse($mahasiswas as $mhs)
                <tr>
                    <td>{{ $mhs->nim }}</td>
                    <td>{{ $mhs->nama }}</td>
                    <td>{{ $mhs->fakultas }}</td>
                    <td>{{ $mhs->jurusan }}</td>
                    <td>{{ $mhs->kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                </tr>
            @empty
                <tr><td colspan='5' style='text-align:center;'>belum ada data mahasiswa.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

</body>
</html>