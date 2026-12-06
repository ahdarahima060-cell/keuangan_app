<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Aplikasi Keuangan</title>
    <style>
        /* Reset & Font */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #f8fafc; color: #1e293b; min-height: 100vh; }

        /* Navbar Atas */
        .navbar { background: white; padding: 16px 5%; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
        .brand { font-size: 22px; font-weight: 800; color: #4f46e5; text-decoration: none; display: flex; align-items: center; gap: 10px; letter-spacing: -0.5px; }
        .user-info { display: flex; align-items: center; gap: 20px; font-size: 14px; font-weight: 500; }
        
        /* Tombol di Navbar */
        .btn-logout { background: #ef4444; color: white; border: none; padding: 8px 16px; border-radius: 6px; cursor: pointer; font-weight: 600; transition: 0.2s; }
        .btn-logout:hover { background: #dc2626; transform: scale(0.98); }

        /* Container Utama */
        .container { max-width: 1100px; margin: 60px auto; padding: 0 20px; }
        .header-title { margin-bottom: 40px; text-align: center; }
        .header-title h1 { font-size: 32px; color: #0f172a; margin-bottom: 10px; font-weight: 800; letter-spacing: -0.5px; }
        .header-title p { color: #64748b; font-size: 16px; }

        /* Pesan Error */
        .alert-error { background-color: #fef2f2; color: #991b1b; padding: 16px; border-radius: 8px; margin-bottom: 24px; border-left: 4px solid #ef4444; text-align: center; }

        /* Grid Menu */
        .menu-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 24px; }
        
        /* Desain Kartu Menu */
        .card { background: white; padding: 40px 20px; border-radius: 16px; text-decoration: none; color: #1e293b; text-align: center; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05), 0 2px 4px -1px rgba(0,0,0,0.03); transition: all 0.3s ease; border: 2px solid transparent; display: flex; flex-direction: column; align-items: center; justify-content: center; }
        .card:hover { transform: translateY(-5px); box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); }
        
        /* Ikon dengan Background Lingkaran */
        .card-icon { font-size: 32px; width: 70px; height: 70px; display: flex; align-items: center; justify-content: center; border-radius: 50%; margin-bottom: 20px; background-color: #f1f5f9; transition: 0.3s; }
        .card-title { font-weight: 700; font-size: 18px; }

        /* Warna Hover Tiap Kartu & Ikon */
        .card.kategori:hover { border-color: #3b82f6; }
        .card.kategori:hover .card-icon { background-color: #dbeafe; }
        
        .card.coa:hover { border-color: #8b5cf6; }
        .card.coa:hover .card-icon { background-color: #ede9fe; }
        
        .card.transaksi:hover { border-color: #f59e0b; }
        .card.transaksi:hover .card-icon { background-color: #fef3c7; }
        
        .card.laporan:hover { border-color: #10b981; }
        .card.laporan:hover .card-icon { background-color: #d1fae5; }

        /* Tampilan Jika Belum Login (Tamu) */
        .guest-view { text-align: center; background: white; padding: 60px 40px; border-radius: 16px; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.05); max-width: 600px; margin: 0 auto; }
        .guest-view h2 { margin-bottom: 15px; color: #0f172a; font-size: 26px; font-weight: 800; }
        .guest-view p { margin-bottom: 30px; color: #64748b; line-height: 1.6; font-size: 16px; }
        .guest-btn { background: linear-gradient(to right, #4f46e5, #7c3aed); color: white; padding: 14px 40px; border-radius: 8px; text-decoration: none; font-weight: bold; font-size: 16px; box-shadow: 0 4px 15px rgba(79, 70, 229, 0.3); transition: 0.3s; display: inline-block; }
        .guest-btn:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(79, 70, 229, 0.4); }
    </style>
</head>
<body>

    <!-- Navbar Atas -->
    <nav class="navbar">
        <a href="/" class="brand">💼 Keuangan App</a>
        <div class="user-info">
            @auth
                <!-- Fungsi str_replace menghapus kata 'Super ' agar tampil 'Halo, Admin' -->
                <span>Halo, <strong>{{ str_replace('Super ', '', auth()->user()->name) }}</strong> ({{ auth()->user()->role }})</span>
                <form action="/logout" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit" class="btn-logout">Logout</button>
                </form>
            @endauth
        </div>
    </nav>

    <!-- Konten Utama -->
    <div class="container">
        @if(session('error'))
            <div class="alert-error">
                {{ session('error') }}
            </div>
        @endif

        @auth
            <!-- ================= TAMPILAN SETELAH LOGIN ================= -->
            <div class="header-title">
                <h1>Dashboard Keuangan</h1>
                <p>Silakan pilih menu di bawah ini untuk mulai mengelola data Anda.</p>
            </div>

            <div class="menu-grid">
                <!-- Menu Khusus Admin -->
                @if(auth()->user()->role === 'admin')
                    <a href="/categories" class="card kategori">
                        <div class="card-icon">📁</div>
                        <div class="card-title">Master Kategori</div>
                    </a>
                    <a href="/chart-of-accounts" class="card coa">
                        <div class="card-icon">📊</div>
                        <div class="card-title">Chart of Account</div>
                    </a>
                @endif

                <!-- Menu Bersama (Admin & Staff) -->
                <a href="/transactions" class="card transaksi">
                    <div class="card-icon">💸</div>
                    <div class="card-title">Daftar Transaksi</div>
                </a>
                <a href="/profit-loss" class="card laporan">
                    <div class="card-icon">📈</div>
                    <div class="card-title">Laporan Profit / Loss</div>
                </a>
            </div>

        @else
            <!-- ================= TAMPILAN TAMU (BELUM LOGIN) ================= -->
            <div class="guest-view">
                <h2>Selamat Datang di Aplikasi Keuangan</h2>
                <p>Sistem pencatatan keuangan modern. Silakan login menggunakan akun Admin atau Staff untuk mengakses dashboard.</p>
                <a href="/login" class="guest-btn">Masuk ke Sistem</a>
            </div>
        @endauth
    </div>

</body>
</html>