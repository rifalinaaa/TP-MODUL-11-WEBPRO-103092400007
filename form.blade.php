<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Data Mahasiswa</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <div class="container">
        <div class="header">
            <h1>Student Data</h1>
            <p>Silakan lengkapi data diri kamu pada form berikut.</p>
        </div>

        <form action="/simpan" method="POST">
            @csrf

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama"
                    placeholder="Masukkan nama lengkap"
                    value="{{ old('nama') }}" required>
                @error('nama')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label>Nomor Induk Mahasiswa (NIM)</label>
                <input type="text" name="nim"
                    placeholder="Masukkan NIM"
                    value="{{ old('nim') }}" required>
                @error('nim')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit">Simpan Data</button>
        </form>
    </div>

</body>
</html>
