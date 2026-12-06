<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Transaksi</title>
    <script src="https://cdn.jsdelivr.net/npm/vue@3/dist/vue.global.js"></script>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f3f4f6; padding: 40px; color: #333; }
        .container { max-width: 900px; margin: 0 auto; background: white; padding: 20px 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        h1 { margin: 0; font-size: 24px; }
        .btn { padding: 8px 16px; border: none; border-radius: 4px; cursor: pointer; color: white; font-weight: bold; text-decoration: none; }
        .btn-blue { background-color: #2563eb; }
        .btn-blue:hover { background-color: #1d4ed8; }
        .btn-green { background-color: #16a34a; margin-top: 10px; }
        .btn-green:hover { background-color: #15803d; }
        .alert-success { background-color: #dcfce7; color: #166534; padding: 12px; border-radius: 4px; margin-bottom: 16px; }
        .alert-error { background-color: #fee2e2; color: #991b1b; padding: 12px; border-radius: 4px; margin-bottom: 16px; }
        .form-box { background-color: #f9fafb; padding: 16px; border: 1px solid #e5e7eb; border-radius: 4px; margin-bottom: 20px; }
        .form-grid { display: grid; grid-template-columns: 1fr 2fr 1fr 1fr; gap: 15px; }
        input, select { width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #f3f4f6; }
        .text-right { text-align: right; }
        .text-red { color: #dc2626; }
        .text-green { color: #16a34a; }
    </style>
</head>
<body>
    <div id="app" class="container">
        <div class="header">
            <h1>Daftar Transaksi</h1>
            <a href="/" style="text-decoration: none; color: #2563eb;">&larr; Kembali ke Dashboard</a>
        </div>

        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert-error">{{ $errors->first() }}</div>
        @endif

        <button @click="showForm = !showForm" class="btn btn-blue" style="margin-bottom: 15px;">
            Tambah Transaksi
        </button>

        <!-- Form Transaksi -->
        <div v-show="showForm" class="form-box">
            <form action="/transactions" method="POST">
                @csrf
                <div class="form-grid">
                    <div>
                        <label>Tanggal</label>
                        <input type="date" name="tanggal" required value="{{ date('Y-m-d') }}">
                    </div>
                    <div>
                        <label>Pilih Akun (COA)</label>
                        <select name="chart_of_account_id" required>
                            <option value="">-- Pilih Akun --</option>
                            @foreach($coas as $coa)
                                <option value="{{ $coa->id }}">{{ $coa->kode }} - {{ $coa->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label>Debit (Pengeluaran)</label>
                        <input type="number" name="debit" placeholder="0">
                    </div>
                    <div>
                        <label>Credit (Pemasukan)</label>
                        <input type="number" name="credit" placeholder="0">
                    </div>
                </div>
                <button type="submit" class="btn btn-green">Simpan Transaksi</button>
            </form>
        </div>

        <!-- Tabel Transaksi -->
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Kode & Nama Akun</th>
                    <th class="text-right">Debit (Rp)</th>
                    <th class="text-right">Credit (Rp)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $index => $trx)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($trx->tanggal)->format('d/m/Y') }}</td>
                    <td>{{ $trx->chartOfAccount->kode }} - {{ $trx->chartOfAccount->nama }}</td>
                    <td class="text-right text-red">{{ $trx->debit > 0 ? number_format($trx->debit, 0, ',', '.') : '-' }}</td>
                    <td class="text-right text-green">{{ $trx->credit > 0 ? number_format($trx->credit, 0, ',', '.') : '-' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align: center;">Belum ada data transaksi.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <script>
        const { createApp, ref } = Vue;
        createApp({ 
            setup() { 
                const showForm = ref(false); 
                return { showForm }; 
            } 
        }).mount('#app');
    </script>
</body>
</html>