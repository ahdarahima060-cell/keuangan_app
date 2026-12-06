<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Transaksi - Aplikasi Keuangan</title>
    <script src="https://cdn.jsdelivr.net/npm/vue@3/dist/vue.global.js"></script>
    <style>
        /* Reset & Font */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #f8fafc; color: #1e293b; min-height: 100vh; }

        /* Navbar Atas */
        .navbar { background: white; padding: 16px 5%; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
        .brand { font-size: 22px; font-weight: 800; color: #4f46e5; text-decoration: none; display: flex; align-items: center; gap: 10px; letter-spacing: -0.5px; }
        .user-info { display: flex; align-items: center; gap: 20px; font-size: 14px; font-weight: 500; }
        .btn-logout { background: #ef4444; color: white; border: none; padding: 8px 16px; border-radius: 6px; cursor: pointer; font-weight: 600; transition: 0.2s; text-decoration: none; }
        .btn-logout:hover { background: #dc2626; }

        /* Container Utama */
        .container { max-width: 1050px; margin: 40px auto; padding: 0 20px; }
        
        /* Kartu Putih Utama */
        .card { background: white; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05), 0 2px 4px -1px rgba(0,0,0,0.03); padding: 30px; }
        
        /* Header di dalam Card */
        .card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; padding-bottom: 15px; border-bottom: 1px solid #e2e8f0; }
        h1 { font-size: 24px; color: #0f172a; font-weight: 700; }
        .btn-back { text-decoration: none; color: #64748b; font-weight: 600; font-size: 14px; transition: 0.2s; }
        .btn-back:hover { color: #4f46e5; }

        /* Notifikasi */
        .alert-success { background-color: #d1fae5; color: #065f46; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; border-left: 4px solid #10b981; }
        .alert-error { background-color: #fee2e2; color: #991b1b; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; border-left: 4px solid #ef4444; }

        /* Tombol */
        .btn-primary { background: #4f46e5; color: white; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 14px; transition: 0.2s; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 6px rgba(79, 70, 229, 0.2); }
        .btn-primary:hover { background: #4338ca; transform: translateY(-1px); }
        .btn-success { background: #10b981; color: white; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; font-weight: 600; margin-top: 15px; transition: 0.2s; }
        .btn-success:hover { background: #059669; }
        
        /* Tombol Edit & Hapus */
        .btn-edit { background: #eff6ff; color: #3b82f6; padding: 6px 12px; border-radius: 6px; text-decoration: none; font-weight: 600; font-size: 13px; transition: 0.2s; margin-right: 5px; display: inline-block; }
        .btn-edit:hover { background: #3b82f6; color: white; }
        .btn-danger { background: #fee2e2; color: #ef4444; border: none; padding: 6px 12px; border-radius: 6px; cursor: pointer; font-weight: 600; font-size: 13px; transition: 0.2s; }
        .btn-danger:hover { background: #ef4444; color: white; }

        /* Form Input */
        .form-box { background: #f8fafc; padding: 20px; border-radius: 8px; border: 1px solid #e2e8f0; margin-bottom: 25px; }
        .form-grid { display: grid; grid-template-columns: 1fr 2fr 1fr 1fr; gap: 15px; }
        .form-group label { display: block; font-weight: 600; font-size: 13px; color: #475569; margin-bottom: 8px; }
        .form-group input, .form-group select { width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; outline: none; transition: 0.2s; background-color: white; }
        .form-group input:focus, .form-group select:focus { border-color: #4f46e5; box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1); }

        /* Tabel Modern */
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background-color: #f1f5f9; color: #475569; font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; padding: 14px 16px; text-align: left; border-bottom: 2px solid #e2e8f0; }
        td { padding: 14px 16px; border-bottom: 1px solid #e2e8f0; color: #1e293b; font-size: 15px; }
        tr:hover td { background-color: #f8fafc; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .empty-state { text-align: center; padding: 30px; color: #94a3b8; font-style: italic; }
        .text-red { color: #ef4444; font-weight: 600; }
        .text-green { color: #10b981; font-weight: 600; }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="/" class="brand">💼 Keuangan App</a>
        <div class="user-info">
            <span>Halo, <strong>{{ str_replace('Super ', '', auth()->user()->name) }}</strong></span>
            <form action="/logout" method="POST" style="margin: 0;">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </nav>

    <div id="app" class="container">
        <div class="card">
            
            <div class="card-header">
                <h1>Daftar Transaksi</h1>
                <a href="/" class="btn-back">← Kembali ke Dashboard</a>
            </div>

            @if(session('success'))
                <div class="alert-success">{{ session('success') }}</div>
            @endif

            @if(session('error'))
                <div class="alert-error">{{ session('error') }}</div>
            @endif

            @if($errors->any())
                <div class="alert-error">{{ $errors->first() }}</div>
            @endif

            <button @click="showForm = !showForm" class="btn-primary">
                <span>+</span> Tambah Transaksi
            </button>

            <div v-show="showForm" class="form-box" style="margin-top: 20px;">
                <form action="/transactions" method="POST">
                    @csrf
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Tanggal</label>
                            <input type="date" name="tanggal" required value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="form-group">
                            <label>Pilih Akun (COA)</label>
                            <select name="chart_of_account_id" required>
                                <option value="">-- Pilih Akun --</option>
                                @foreach($coas as $coa)
                                    <option value="{{ $coa->id }}">{{ $coa->kode }} - {{ $coa->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Debit (Pengeluaran)</label>
                            <input type="number" name="debit" placeholder="0">
                        </div>
                        <div class="form-group">
                            <label>Credit (Pemasukan)</label>
                            <input type="number" name="credit" placeholder="0">
                        </div>
                    </div>
                    <button type="submit" class="btn-success">Simpan Transaksi</button>
                </form>
            </div>

            <table>
                <thead>
                    <tr>
                        <th class="text-center" style="width: 60px;">No</th>
                        <th>Tanggal</th>
                        <th>Kode & Nama Akun</th>
                        <th class="text-right">Debit (Rp)</th>
                        <th class="text-right">Credit (Rp)</th>
                        <th class="text-center" style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $index => $trx)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>{{ \Carbon\Carbon::parse($trx->tanggal)->format('d/m/Y') }}</td>
                        <td style="font-weight: 500;">{{ $trx->chartOfAccount->kode }} - {{ $trx->chartOfAccount->nama }}</td>
                        <td class="text-right text-red">{{ $trx->debit > 0 ? number_format($trx->debit, 0, ',', '.') : '-' }}</td>
                        <td class="text-right text-green">{{ $trx->credit > 0 ? number_format($trx->credit, 0, ',', '.') : '-' }}</td>
                        
                        <td class="text-center">
                            <!-- FITUR EDIT & HAPUS HANYA UNTUK ADMIN -->
                            @if(auth()->user()->role === 'admin')
                                <a href="{{ route('transactions.edit', $trx->id) }}" class="btn-edit">Edit</a>
                                <form action="{{ route('transactions.destroy', $trx->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus transaksi ini?');" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-danger">Hapus</button>
                                </form>
                            @else
                                <!-- Tampilan untuk Staff (Hanya strip) -->
                                <span style="color: #cbd5e1; font-size: 13px;">-</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="empty-state">Belum ada data transaksi. Silakan tambahkan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

    <script>
        const { createApp, ref } = Vue;
        createApp({ setup() { const showForm = ref(false); return { showForm }; } }).mount('#app');
    </script>
</body>
</html>