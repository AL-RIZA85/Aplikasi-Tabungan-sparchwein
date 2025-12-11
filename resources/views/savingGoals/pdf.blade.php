<!DOCTYPE html>
<html>
<head>
    <title>Laporan Transaksi</title>
    <style>
        body { font-family: sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table, th, td { border: 1px solid #000; }
        th, td { padding: 8px; text-align: left; }
    </style>
</head>
<body>

    <h2>Laporan Transaksi: {{ $goal->title }}</h2>
    <p>Target: Rp {{ number_format($goal->target_amount) }}</p>

    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Nominal</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($goal->transactions as $t)
            <tr>
                <td>{{ $t->transaction_date }}</td>
                <td>Rp {{ number_format($t->amount) }}</td>
                <td>{{ $t->note }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
