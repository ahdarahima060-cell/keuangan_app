<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Laporan Profit / Loss</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f3f4f6; padding: 40px; color: #333; }
        .container { max-width: 1000px; margin: 0 auto; background: white; padding: 20px 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); overflow-x: auto; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        h1 { margin: 0; font-size: 24px; }
        .btn-export { text-decoration: none; background-color: #16a34a; color: white; padding: 8px 16px; border-radius: 4px; font-weight: bold; margin-right: 10px; }
        .btn-export:hover { background-color: #15803d; }
        .btn-back { text-decoration: none; color: #2563eb; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 14px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #f3f4f6; }
        .text-right { text-align: right; }
        .bg-light { background-color: #f9fafb; font-weight: bold; }
        .text-green { color: #16a34a; font-weight: bold; }
        .text-red { color: #dc2626; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Laporan Profit / Loss</h1>
            <div>
                <!-- INI KODE DEBUG UNTUK CEK ROLE KAMU -->
                <span style="font-size: 12px; color: #666; margin-right: 15px;">
                    Login sebagai: {{ auth()->user()->name ?? 'Tamu' }} (Role: {{ auth()->user()->role ?? 'Tidak ada' }})
                </span>

                @if(auth()->check() && auth()->user()->role === 'admin')
                    <a href="/profit-loss/export" class="btn-export">Export Excel</a>
                @endif
                
                <a href="/" class="btn-back">&larr; Kembali ke Dashboard</a>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th style="width: 200px;">Category</th>
                    @foreach($months as $month)
                        <th class="text-right">{{ $month }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                <tr class="bg-light"><td colspan="{{ count($months) + 1 }}">INCOME</td></tr>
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
                <tr class="bg-light">
                    <td>Total Income</td>
                    @foreach($months as $month)
                        <td class="text-right text-green">{{ number_format($reportData[$month]['total_income'], 0, ',', '.') }}</td>
                    @endforeach
                </tr>
                <tr class="bg-light"><td colspan="{{ count($months) + 1 }}">EXPENSE</td></tr>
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
                <tr class="bg-light">
                    <td>Total Expense</td>
                    @foreach($months as $month)
                        <td class="text-right text-red">{{ number_format($reportData[$month]['total_expense'], 0, ',', '.') }}</td>
                    @endforeach
                </tr>
                <tr class="bg-light" style="font-size: 16px;">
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
</body>
</html>