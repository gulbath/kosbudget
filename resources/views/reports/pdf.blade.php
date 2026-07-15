<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Keuangan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }
        .header h2 {
            margin: 0;
            color: #004085;
        }
        .header p {
            margin: 5px 0 0 0;
            color: #666;
        }
        .summary {
            width: 100%;
            margin-bottom: 20px;
        }
        .summary td {
            padding: 5px;
            font-size: 14px;
        }
        .text-right {
            text-align: right;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .table th, .table td {
            border: 1px solid #ddd;
            padding: 8px;
        }
        .table th {
            background-color: #f2f2f2;
            font-weight: bold;
            text-align: left;
        }
        .text-success { color: #28a745; }
        .text-danger { color: #dc3545; }
    </style>
</head>
<body>
    <div class="header">
        <h2>KOSBUDGET REPORT</h2>
        <p>Laporan Transaksi Keuangan: {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</p>
    </div>

    <table class="summary">
        <tr>
            <td><strong>Total Pemasukan:</strong> <span class="text-success">Rp {{ number_format($totalIncome, 0, ',', '.') }}</span></td>
            <td class="text-right"><strong>Total Pengeluaran:</strong> <span class="text-danger">Rp {{ number_format($totalExpense, 0, ',', '.') }}</span></td>
        </tr>
        <tr>
            <td colspan="2" style="text-align: center; font-size: 16px; padding-top: 10px;">
                <strong>Net Cash Flow:</strong> 
                <span class="{{ $totalIncome - $totalExpense >= 0 ? 'text-success' : 'text-danger' }}">
                    Rp {{ number_format($totalIncome - $totalExpense, 0, ',', '.') }}
                </span>
            </td>
        </tr>
    </table>

    <h3>Rincian Pemasukan</h3>
    <table class="table">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Kategori</th>
                <th>Keterangan</th>
                <th class="text-right">Nominal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($incomes as $income)
            <tr>
                <td>{{ \Carbon\Carbon::parse($income->transaction_date)->format('d/m/Y') }}</td>
                <td>{{ $income->category->name }}</td>
                <td>{{ $income->note ?? '-' }}</td>
                <td class="text-right text-success">Rp {{ number_format($income->amount, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" style="text-align:center;">Tidak ada pemasukan dalam periode ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <h3>Rincian Pengeluaran</h3>
    <table class="table">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Kategori</th>
                <th>Keterangan</th>
                <th class="text-right">Nominal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($expenses as $expense)
            <tr>
                <td>{{ \Carbon\Carbon::parse($expense->transaction_date)->format('d/m/Y') }}</td>
                <td>{{ $expense->category->name }}</td>
                <td>{{ $expense->note ?? '-' }}</td>
                <td class="text-right text-danger">Rp {{ number_format($expense->amount, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" style="text-align:center;">Tidak ada pengeluaran dalam periode ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 30px; font-size: 10px; text-align: center; color: #999;">
        Dihasilkan oleh Sistem KosBudget pada {{ now()->format('d M Y H:i') }}
    </div>
</body>
</html>
