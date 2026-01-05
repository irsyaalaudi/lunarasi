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
    <a href="#" class="login-btn">Masuk</a>
</div>

<!-- Card Register -->
<div class="container">
    <div class="card">
        <h2>Buat Akun</h2>

        <form>
            <div class="input-group">
                <span class="icon">👤</span>
                <input type="text" placeholder="Nama pengguna" required>
            </div>

            <div class="input-group">
                <span class="icon"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-envelope" viewBox="0 0 16 16">
                <path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1zm13 2.383-4.708 2.825L15 11.105zm-.034 6.876-5.64-3.471L8 9.583l-1.326-.795-5.64 3.47A1 1 0 0 0 2 13h12a1 1 0 0 0 .966-.741M1 11.105l4.708-2.897L1 5.383z"/>
                </svg></span>
                <input type="email" placeholder="Email" required>
            </div>

            <div class="input-group">
                <span class="icon">🔒</span>
                <input type="password" placeholder="Kata sandi" required>
            </div>

            <div class="input-group">
                <span class="icon">🔒</span>
                <input type="password" placeholder="Konfirmasi sandi" required>
            </div>

            <button type="submit" class="btn-submit">Masuk</button>
        </form>

        <p class="footer-text">
            Sudah punya akun?
            <a href="/">Masuk aplikasi</a>
        </p>
    </div>
</div>

</body>
</html>
