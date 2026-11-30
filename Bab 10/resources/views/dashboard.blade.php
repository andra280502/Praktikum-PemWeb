@extends('layouts.app')

@section('title')
    Dashboard | Catshop Admin
@endsection

@section('content')
    <div style="margin-bottom: 20px;">
        <h3 id="greeting-title" style="margin: 0 0 4px 0; color: #2c3e50;">Selamat Datang, {{ Auth::user()->name }}</h3>
        <p id="greeting-subtitle" style="margin: 0; font-size: 14px; color: #666;">Ringkasan aktivitas toko Catshop Anda hari ini.</p>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 24px;">
        <div style="background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.06); border-left: 4px solid #ffb72b;">
            <div style="font-size: 13px; color: #666; margin-bottom: 6px;">Total Kategori</div>
            <div style="font-size: 26px; font-weight: 700; color: #2c3e50;">{{ $totalCategories }}</div>
        </div>
        <div style="background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.06); border-left: 4px solid #2c3e50;">
            <div style="font-size: 13px; color: #666; margin-bottom: 6px;">Total Transaksi</div>
            <div style="font-size: 26px; font-weight: 700; color: #2c3e50;">{{ $totalTransactions }}</div>
        </div>
        <div style="background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.06); border-left: 4px solid #27ae60;">
            <div style="font-size: 13px; color: #666; margin-bottom: 6px;">Total Pendapatan</div>
            <div style="font-size: 26px; font-weight: 700; color: #2c3e50;">Rp. {{ number_format($totalRevenue, 0, ',', '.') }}</div>
        </div>
    </div>

    <h4 style="margin-bottom: 12px; color: #2c3e50;">Transaksi Terbaru</h4>
    <table class="table-data">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($recentTransactions as $transaction)
                <tr>
                    <td>{{ $transaction->updated_at }}</td>
                    <td>{{ $transaction->nama }}</td>
                    <td>{{ $transaction->jenis }}</td>
                    <td>Rp. {{ number_format($transaction->harga, 0, ',', '.') }}</td>
                    <td>{{ $transaction->status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" align="center">Belum ada transaksi</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <script>
        (function () {
            const hour = new Date().getHours();
            const userName = @json(Auth::user()->name);
            let sapaan = 'Selamat Malam';

            if (hour >= 4 && hour < 11) {
                sapaan = 'Selamat Pagi';
            } else if (hour >= 11 && hour < 15) {
                sapaan = 'Selamat Siang';
            } else if (hour >= 15 && hour < 18) {
                sapaan = 'Selamat Sore';
            }

            document.getElementById('greeting-title').textContent = `${sapaan}, ${userName}!`;
        })();
    </script>
@endsection
