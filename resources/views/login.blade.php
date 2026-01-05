<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Buat Akun</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<!-- Header -->
<div class="header">
    <a href="#" class="back">Kembali ke beranda</a>
</div>

<!-- Card Register -->
<div class="container">
    <div class="card">
        <h2>Masuk ke Aplikasi</h2>

        <form>
            <div class="input-group">
                <span class="icon">👤</span>
                <input type="text" placeholder="Nama pengguna" required>
            </div>

            <div class="input-group">
                <span class="icon">🔒</span>
                <input type="password" placeholder="Kata sandi" required>
            </div>

           <button type="submit" class="btn-submit">Masuk</button> 
        
        </form>

        <p class="footer-text">
            Belum punya akun?
            <a href="/register">Daftar sekarang</a>
        </p>
    </div>
</div>

</body>
</html>
