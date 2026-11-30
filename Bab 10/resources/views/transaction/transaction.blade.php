@extends('layouts.app')

@section('title')
    Transaksi | Catshop Admin
@endsection
@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
        <h3 style="margin: 0;">Transaction</h3>
        <a href="{{ route('transaksi.cetak') }}" class="btn btn-tambah" style="text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
            <i class="bx bx-printer"></i> Cetak PDF
        </a>
    </div>
    <table class="table-data">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transactions as $transaction)
                @php
                    $statusLower = strtolower($transaction->status);
                    $badgeBg = match (true) {
                        in_array($statusLower, ['success', 'succes', 'settlement']) => '#d4edda',
                        in_array($statusLower, ['failed', 'cancelled']) => '#f8d7da',
                        default => '#fff3cd',
                    };
                    $badgeColor = match (true) {
                        in_array($statusLower, ['success', 'succes', 'settlement']) => '#155724',
                        in_array($statusLower, ['failed', 'cancelled']) => '#721c24',
                        default => '#856404',
                    };
                @endphp
                <tr>
                    <td>{{ $transaction->updated_at }}</td>
                    <td>{{ $transaction->nama }}</td>
                    <td>{{ $transaction->jenis }}</td>
                    <td>Rp. {{ number_format($transaction->harga, 0, ',', '.') }}</td>
                    <td>
                        <span style="background: {{ $badgeBg }}; color: {{ $badgeColor }}; padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 600;">
                            {{ $transaction->status }}
                        </span>
                    </td>
                    <td>
                        <button type="button" class="btn_detail"
                            data-tanggal="{{ $transaction->updated_at?->format('d-m-Y H:i') }}"
                            data-nama="{{ $transaction->nama }}"
                            data-kategori="{{ $transaction->jenis }}"
                            data-harga="Rp. {{ number_format($transaction->harga, 0, ',', '.') }}"
                            data-nomorhp="{{ $transaction->nomorhp }}"
                            data-alamat="{{ $transaction->alamat }}"
                            data-status="{{ $transaction->status }}"
                            onclick="showDetails(this)">Detail</button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" align="center">Tidak ada data</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div id="detailModal" onclick="closeDetailModal()" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.45); z-index: 999; align-items: center; justify-content: center; padding: 16px;">
        <div onclick="event.stopPropagation()" style="background: #fff; border-radius: 12px; max-width: 440px; width: 100%; padding: 24px; box-shadow: 0 12px 32px rgba(0,0,0,0.18);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; border-bottom: 1px solid #eee; padding-bottom: 10px;">
                <h4 style="margin: 0; color: #2c3e50;">Detail Transaksi</h4>
                <button type="button" onclick="closeDetailModal()" style="background: none; border: none; font-size: 20px; cursor: pointer; color: #666;">&times;</button>
            </div>
            <div style="display: grid; row-gap: 10px; font-size: 14px; color: #333;">
                <div><strong>Tanggal:</strong> <span id="d-tanggal"></span></div>
                <div><strong>Nama:</strong> <span id="d-nama"></span></div>
                <div><strong>Kategori:</strong> <span id="d-kategori"></span></div>
                <div><strong>Harga:</strong> <span id="d-harga"></span></div>
                <div><strong>No. HP:</strong> <span id="d-nomorhp"></span></div>
                <div><strong>Alamat:</strong> <span id="d-alamat"></span></div>
                <div><strong>Status:</strong> <span id="d-status"></span></div>
            </div>
            <div style="margin-top: 20px; text-align: right;">
                <button type="button" onclick="closeDetailModal()" class="btn btn-tambah" style="cursor: pointer;">Tutup</button>
            </div>
        </div>
    </div>

    <script>
        function showDetails(button) {
            document.getElementById('d-tanggal').textContent = button.dataset.tanggal || '-';
            document.getElementById('d-nama').textContent = button.dataset.nama || '-';
            document.getElementById('d-kategori').textContent = button.dataset.kategori || '-';
            document.getElementById('d-harga').textContent = button.dataset.harga || '-';
            document.getElementById('d-nomorhp').textContent = button.dataset.nomorhp || '-';
            document.getElementById('d-alamat').textContent = button.dataset.alamat || '-';
            document.getElementById('d-status').textContent = button.dataset.status || '-';
            document.getElementById('detailModal').style.display = 'flex';
        }

        function closeDetailModal() {
            document.getElementById('detailModal').style.display = 'none';
        }
    </script>
@endsection
