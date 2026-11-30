<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Laporan Data Transaksi</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10pt;
            color: #222;
        }

        .header {
            margin-bottom: 16px;
            border-bottom: 2px solid #2c3e50;
            padding-bottom: 8px;
        }

        .header h2 {
            margin: 0 0 4px 0;
            color: #2c3e50;
        }

        .header p {
            margin: 0;
            font-size: 9pt;
            color: #555;
        }

        .table-data {
            border-collapse: collapse;
            width: 100%;
        }

        .table-data th,
        .table-data td {
            border: 1px solid #333;
            padding: 8px 10px;
            text-align: left;
        }

        .table-data th {
            background-color: #2c3e50;
            color: #ffffff;
            text-align: center;
        }

        .table-data td.center {
            text-align: center;
        }

        .table-data td.right {
            text-align: right;
        }

        .table-data tbody tr:nth-child(even) {
            background-color: #f4f6f8;
        }
    </style>
</head>

<body>
    <div class="header">
        <h2>Laporan Data Transaksi - Catshop</h2>
        <p>Dicetak pada: {{ now()->format('d-m-Y H:i') }}</p>
    </div>

    <table class="table-data">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Status</th>
                <th>Nomor HP</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transactions as $transaction)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td class="center">{{ $transaction->updated_at }}</td>
                    <td>{{ $transaction->nama }}</td>
                    <td>{{ $transaction->jenis }}</td>
                    <td class="right">Rp. {{ number_format($transaction->harga, 0, ',', '.') }}</td>
                    <td class="center">{{ $transaction->status }}</td>
                    <td class="center">{{ $transaction->nomorhp }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="center">Tidak ada data</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>

</html>
