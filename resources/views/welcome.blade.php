<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Aplikasi Keuangan</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f3f4f6;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            max-width: 800px;
            width: 90%;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #eee;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }
        h1 {
            color: #1f2937;
            margin: 0 0 10px 0;
        }
        p {
            color: #6b7280;
            margin-bottom: 30px;
        }
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }
        .card {
            display: block;
            background-color: #2563eb;
            color: white;
            padding: 20px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            text-align: center;
            transition: background 0.3s;
        }
        .card:hover {
            background-color: #1d4ed8;
        }
        .card-report {
            background-color: #16a34a;
        }
        .card-report:hover {
            background-color: #15803d;
        }
        .btn-logout {
            background-color: #dc2626;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
        }
        .btn-logout:hover {
            background-color: #b91c1c;
        }
        .alert-error {
            background-color: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

    <div class="container">
        <!-- Header (Nama User & Logout) -->
        <div class="header">
            <div>
                @auth
                    Halo, <strong>{{ auth()->user()->name }}</strong> 
                    (Role: <strong>{{ auth()->user()->role }}</strong>)
                @else
                    Selamat datang, Tamu
                @endauth
            </div>
            <div>
                @auth
                    <form action="/logout" method="POST" style="margin: 0;">
                        @csrf
                        <button type="submit" class="btn-logout">Logout</button>
                    </form>
                @else
                    <a href="/login" style="text-decoration: none; color: #2563eb; font-weight: bold;">Login</a>
                @endauth
            </div>
        </div>

        <h1>Dashboard Keuangan</h1>
        <p>Silakan pilih menu di bawah ini untuk mulai mengelola data.</p>

        <!-- Pesan Error (Jika staff mencoba buka halaman admin) -->
        @if(session('error'))
            <div class="alert-error">
                {{ session('error') }}
            </div>
        @endif

        <!-- Menu Grid -->
        <div class="menu-grid">
            <!-- Menu HANYA untuk Admin -->
            @if(auth()->check() && auth()->user()->role === 'admin')
                <a href="/categories" class="card">Master Kategori</a>
                <a href="/chart-of-accounts" class="card">Chart of Account (COA)</a>
            @endif

            <!-- Menu untuk Admin & Staff (Wajib Login) -->
            @auth
                <a href="/transactions" class="card">Daftar Transaksi</a>
                <a href="/profit-loss" class="card card-report">Laporan Profit / Loss</a>
            @endauth
        </div>
    </div>

</body>
</html>