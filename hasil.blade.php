<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <div class="container">
        <div class="header">
            <h1>Data Berhasil Disimpan!</h1>
            <p>Berikut merupakan informasi mahasiswa yang telah kamu masukkan.</p>
        </div>

        <div class="result-item">
            <p class="label">Nama Lengkap</p>
            <p class="value">{{ $nama }}</p>
        </div>

        <div class="result-item">
            <p class="label">Nomor Induk Mahasiswa</p>
            <p class="value">{{ $nim }}</p>
        </div>

        <a href="/" class="back-link">← Kembali ke Form</a>
    </div>

</body>
</html>
