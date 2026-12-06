<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Profit / Loss - Aplikasi Keuangan</title>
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
        .container { max-width: 1100px; margin: 40px auto; padding: 0 20px; }
        
        /* Kartu Putih Utama */
        .card { background: white; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05), 0 2px 4px -1px rgba(0,0,0,0.03); padding: 30px; overflow-x: auto; }
        
        /* Header di dalam Card */
        .card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; padding-bottom: 15px; border-bottom: 1px solid #e2e8f0; flex-wrap: wrap; gap: 15px; }
        .header-left h1 { font-size: 24px; color: #0f172a; font-weight: 700; }
        .header-right { display: flex; align-items: center; gap: 15px; }
        
        /* Tombol */
        .btn-export { background: #10b981; color: white; text-decoration: none; padding: 10px 20px; border-radius: 8px; font-weight: 600; font-size: 14px; transition: 0.2s; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 6px rgba(16, 185, 129, 0.2); }
        .btn-export:hover { background: #059669; transform: translateY(-1px); }
        .btn-back { text-decoration: none; color: #64748b; font-weight: 600; font-size: 14px; transition: 0.2s; }
        .btn-back:hover { color: #4f46e5; }

        /* Tabel Laporan */
        table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 14px; }
        th { background-color: #f1f5f9; color: #475569; font-weight: 700; font-size: 13px; text-transform: uppercase; padding: 14px 16px; text-align: left; border-bottom: 2px solid #e2e8f0; }
        td { padding: 12px 16px; border-bottom: 1px solid #e2e8f0; color: #1e293b; }
        
        /* Gaya Baris Khusus Laporan */
        .bg-section { background-color: #f8fafc; font-weight: 700; color: #334155; }
        .bg-total { background-color: #f1f5f9; font-weight: 700; }
        .text-right { text-align: right; }
        .text-green { color: #10b981; font-weight: 700; }
        .text-red { color: #ef4444; font-weight: 700; }
        .net-income-row { font-size: 16px; border-top: 2px solid #cbd5e1; }
    </style>
</head>
<body>

    <!-- Navbar Atas -->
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

    <!-- Konten Utama -->
    <div class="container">
        <div class="card">
            
            <div class="card-header">
                <div class="header-left">
                    <h1>Laporan Profit / Loss</h1>
                </div>
                <div class="header-right">
                    <!-- Tombol Export HANYA Admin -->
                    @if(auth()->check() && auth()->user()->role === 'admin')
                        <a href="/profit-loss/export" class="btn-export">
                            📥 Export Excel
                        </a>
                    @endif
                    
                    <a href="/" class="btn-back">← Kembali ke Dashboard</a>
                </div>
            </div>

            <!-- Tabel Laporan -->
            <table>
                <thead>
                    <tr>
                        <th style="width: 250px;">Category</th>
                        @foreach($months as $month)
                            <th class="text-right">{{ $month }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    <!-- BAGIAN INCOME -->
                    <tr class="bg-section">
                        <td colspan="{{ count($months) + 1 }}">INCOME</td>
                    </tr>
                    <tr>
                        <td>Salary</td>
                        @foreach($months as $month)
                            <td class="text-right">{{ number_format($reportData[$month]['categories']['Salary'] ?? 0, 0, ',', '.') }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td>Other Income</td>
                        @foreach($months as $month)
                            <td class="text-right">{{ number_format($reportData[$month]['categories']['Other Income'] ?? 0, 0, ',', '.') }}</td>
                        @endforeach
                    </tr>
                    <tr class="bg-total">
                        <td>Total Income</td>
                        @foreach($months as $month)
                            <td class="text-right text-green">{{ number_format($reportData[$month]['total_income'], 0, ',', '.') }}</td>
                        @endforeach
                    </tr>

                    <!-- BAGIAN EXPENSE -->
                    <tr class="bg-section">
                        <td colspan="{{ count($months) + 1 }}">EXPENSE</td>
                    </tr>
                    <tr>
                        <td>Family Expense</td>
                        @foreach($months as $month)
                            <td class="text-right">{{ number_format($reportData[$month]['categories']['Family Expense'] ?? 0, 0, ',', '.') }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td>Transport Expense</td>
                        @foreach($months as $month)
                            <td class="text-right">{{ number_format($reportData[$month]['categories']['Transport Expense'] ?? 0, 0, ',', '.') }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td>Meal Expense</td>
                        @foreach($months as $month)
                            <td class="text-right">{{ number_format($reportData[$month]['categories']['Meal Expense'] ?? 0, 0, ',', '.') }}</td>
                        @endforeach
                    </tr>
                    <tr class="bg-total">
                        <td>Total Expense</td>
                        @foreach($months as $month)
                            <td class="text-right text-red">{{ number_format($reportData[$month]['total_expense'], 0, ',', '.') }}</td>
                        @endforeach
                    </tr>

                    <!-- BAGIAN NET INCOME -->
                    <tr class="bg-total net-income-row">
                        <td>Net Income</td>
                        @foreach($months as $month)
                            <td class="text-right {{ $reportData[$month]['net_income'] >= 0 ? 'text-green' : 'text-red' }}">
                                {{ number_format($reportData[$month]['net_income'], 0, ',', '.') }}
                            </td>
                        @endforeach
                    </tr>
                </tbody>
            </table>

        </div>
    </div>

</body>
</html>