<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Transaksi - Aplikasi Keuangan</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #f8fafc; color: #1e293b; min-height: 100vh; }

        .navbar { background: white; padding: 16px 5%; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
        .brand { font-size: 22px; font-weight: 800; color: #4f46e5; text-decoration: none; display: flex; align-items: center; gap: 10px; letter-spacing: -0.5px; }
        .user-info { display: flex; align-items: center; gap: 20px; font-size: 14px; font-weight: 500; }
        .btn-logout { background: #ef4444; color: white; border: none; padding: 8px 16px; border-radius: 6px; cursor: pointer; font-weight: 600; transition: 0.2s; text-decoration: none; }
        .btn-logout:hover { background: #dc2626; }

        .container { max-width: 800px; margin: 40px auto; padding: 0 20px; }
        .card { background: white; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05), 0 2px 4px -1px rgba(0,0,0,0.03); padding: 30px; }
        
        .card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; padding-bottom: 15px; border-bottom: 1px solid #e2e8f0; }
        h1 { font-size: 24px; color: #0f172a; font-weight: 700; }
        .btn-back { text-decoration: none; color: #64748b; font-weight: 600; font-size: 14px; transition: 0.2s; }
        .btn-back:hover { color: #4f46e5; }

        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-weight: 600; font-size: 14px; color: #475569; margin-bottom: 8px; }
        .form-group input, .form-group select { width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; outline: none; transition: 0.2s; }
        .form-group input:focus, .form-group select:focus { border-color: #4f46e5; box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1); }

        .alert-error { background-color: #fee2e2; color: #991b1b; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; border-left: 4px solid #ef4444; }

        .btn { padding: 10px 20px; border: none; border-radius: 8px; cursor: pointer; color: white; font-weight: 600; font-size: 14px; transition: 0.2s; text-decoration: none; display: inline-block; }
        .btn-success { background: #10b981; box-shadow: 0 4px 6px rgba(16, 185, 129, 0.2); }
        .btn-success:hover { background: #059669; transform: translateY(-1px); }
        .btn-cancel { background: #f1f5f9; color: #475569; margin-left: 10px; }
        .btn-cancel:hover { background: #e2e8f0; }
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

    <div class="container">
        <div class="card">
            
            <div class="card-header">
                <h1>Edit Transaksi</h1>
                <a href="{{ route('transactions.index') }}" class="btn-back">← Kembali</a>
            </div>

            @if($errors->any())
                <div class="alert-error">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('transactions.update', $transaction->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="form-grid">
                    <div class="form-group">
                        <label>Tanggal</label>
                        <input type="date" name="tanggal" value="{{ \Carbon\Carbon::parse($transaction->tanggal)->format('Y-m-d') }}" required>
                    </div>
                    <div class="form-group">
                        <label>Pilih Akun (COA)</label>
                        <select name="chart_of_account_id" required>
                            @foreach($coas as $coa)
                                <option value="{{ $coa->id }}" {{ $transaction->chart_of_account_id == $coa->id ? 'selected' : '' }}>
                                    {{ $coa->kode }} - {{ $coa->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label>Debit (Pengeluaran)</label>
                        <input type="number" name="debit" value="{{ $transaction->debit > 0 ? $transaction->debit : '' }}" placeholder="0">
                    </div>
                    <div class="form-group">
                        <label>Credit (Pemasukan)</label>
                        <input type="number" name="credit" value="{{ $transaction->credit > 0 ? $transaction->credit : '' }}" placeholder="0">
                    </div>
                </div>

                <button type="submit" class="btn btn-success">Update Transaksi</button>
                <a href="{{ route('transactions.index') }}" class="btn btn-cancel">Batal</a>
            </form>

        </div>
    </div>

</body>
</html>