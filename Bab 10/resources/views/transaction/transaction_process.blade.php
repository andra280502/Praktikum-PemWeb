<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <!-- @TODO: replace SET_YOUR_CLIENT_KEY_HERE with your client key -->
    <script type="text/javascript" src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ config('midtrans.client_key') }}"></script>
    <!-- Note: replace with src="https://app.midtrans.com/snap/snap.js" for Production environment -->
    <title>Transaksi</title>
    <style>
        body {
            background-color: #ffb72b;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }

        .container {
            background-color: #ffffff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .card {
            width: 18rem;
            position: relative;
        }

        .card-img-top {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 10px 10px 0 0;
            /* Tambahkan overlay dan bayangan */
            position: relative;
        }

        .card-overlay {
            /* position: absolute; */
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.3);
            border-radius: 10px 10px 0 0;
        }

        .card-body {
            padding: 20px;
        }

        h5.card-title {
            color: #333;
        }

        table {
            width: 100%;
            margin-top: 10px;
            border-collapse: collapse;
        }

        table, th, td {
            border: 1px solid #ddd;
        }

        th, td {
            padding: 8px;
            text-align: left;
        }

        button {
            background-color: #ffb72b;
            color: #ffffff;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 10px;
        }

        button:hover {
            background-color: #ff9900;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="card">
            <img src="{{ asset('assets/Payment.png') }}" class="card-img-top" alt="...">
            <div class="card-overlay"></div>
            <div class="card-body">
                <h5 class="card-title">Detail Pesanan</h5>
                <table>
                    <tr>
                        <td>Nama </td>
                        <td>:</td>
                        <td>{{ $order->nama }}</td>
                    </tr>
                    <tr>
                        <td>Alamat</td>
                        <td>:</td>
                        <td>{{ $order->alamat }}</td>
                    </tr>
                    <tr>
                        <td>No Telphone</td>
                        <td>:</td>
                        <td>{{ $order->nomorhp }}</td>
                    </tr>
                    <tr>
                        <td>Pesanan</td>
                        <td>:</td>
                        <td>{{ $order->jenis }}</td>
                    </tr>
                    <tr>
                        <td>Harga</td>
                        <td>:</td>
                        <td>Rp. {{$order->harga}}</td>
                    </tr>
                </table>
                <button class="btn" id="pay-button">Bayar Sekarang</button>
                <button class="btn" id="cancel-button">Batal</button>
            </div>
        </div>
    </div>

    <script type="text/javascript">
        var payButton = document.getElementById('pay-button');
        payButton.addEventListener('click', function () {
            console.log('Snap Token:', '{{$snapToken}}');
            window.snap.pay('{{$snapToken}}', {
                onSuccess: function (result) {
                    alert("Pembayaran berhasil!");
                    console.log(result);
                    redirectToWelcome(); // Panggil fungsi untuk mengarahkan ke welcome.blade.php
                },
                onPending: function (result) {
                    alert("Menunggu pembayaran.");
                    console.log(result);
                },
                onError: function (result) {
                    alert("Pembayaran gagal!");
                    console.log(result);
                },
                onClose: function () {
                    alert('Anda menutup popup tanpa menyelesaikan pembayaran');
                }
            });
        });
    
        // Optional: Tambahkan event listener untuk tombol Batal
        var cancelButton = document.getElementById('cancel-button');
        cancelButton.addEventListener('click', function () {
            // Implementasikan aksi pembatalan di sini
            alert('Pembayaran dibatalkan');
            redirectToWelcome(); // Panggil fungsi untuk mengarahkan ke welcome.blade.php setelah pembatalan
        });
    
        function redirectToWelcome() {
            // Redirect ke halaman welcome.blade.php
            window.location.href = '/';
        }
    </script>
</body>

</html>
