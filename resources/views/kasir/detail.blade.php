<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan - DKRIUK</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f3f4f6;
            color: #333;
        }

        header {
            background: #a90000;
            color: white;
            padding: 22px 35px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .header-user {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 14px;
        }

        .logout-button {
            background: transparent;
            color: white;
            border: 1px solid rgba(255, 255, 255, .6);
            padding: 8px 14px;
            border-radius: 6px;
            cursor: pointer;
        }

        .alert {
            padding: 14px 18px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: bold;
        }

        .alert.success { background: #d4edda; color: #155724; }
        .alert.error { background: #f8d7da; color: #721c24; }

        .action-button {
            background: #a90000;
            color: white;
            border: none;
            padding: 13px 22px;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
        }

        header h1 {
            color: #ffcf35;
            font-size: 27px;
        }

        header p {
            margin-top: 5px;
        }

        .container {
            max-width: 1000px;
            margin: auto;
            padding: 35px 25px;
        }

        .back-button {
            display: inline-block;
            margin-bottom: 20px;
            color: #a90000;
            text-decoration: none;
            font-weight: bold;
        }

        h2 {
            color: #a90000;
            margin-bottom: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 20px;
        }

        .info {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .info p {
            margin-bottom: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th,
        td {
            padding: 13px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background: #fff3f3;
            color: #a90000;
        }

        .total {
            text-align: right;
            color: #a90000;
            font-size: 22px;
            font-weight: bold;
            margin-top: 20px;
        }

        .status {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 6px;
            background: #fff3cd;
            color: #856404;
            font-weight: bold;
        }

        @media(max-width: 600px) {
            .info {
                grid-template-columns: 1fr;
            }

            .card {
                padding: 15px;
                overflow-x: auto;
            }
        }
    </style>
</head>

<body>

    <header>
        <div>
            <h1>DKRIUK</h1>
            <p>FRIED CHICKEN | DETAIL PESANAN</p>
        </div>

        <div class="header-user">
            <span>{{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-button">Keluar</button>
            </form>
        </div>
    </header>

    <div class="container">

        <a href="{{ route('kasir.index') }}" class="back-button">
            ← Kembali ke Daftar Pesanan
        </a>

        <h2>Detail Pesanan</h2>

        @if (session('success'))
            <div class="alert success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert error">{{ session('error') }}</div>
        @endif

        <div class="card">
            <div class="info">
                <div>
                    <p><strong>Kode Pesanan:</strong></p>
                    <p>{{ $order->order_code }}</p>
                </div>

                <div>
                    <p><strong>Nama Pelanggan:</strong></p>
                    <p>{{ $order->customer_name }}</p>
                </div>

                <div>
                    <p><strong>Metode Pembayaran:</strong></p>
                    <p>{{ $order->payment_method }}</p>
                </div>

                <div>
                    <p><strong>Status Pembayaran:</strong></p>
                    <p><span class="status">{{ $order->payment_status }}</span></p>
                </div>

                <div>
                    <p><strong>Status Pesanan:</strong></p>
                    <p><span class="status">{{ $order->order_status }}</span></p>
                </div>

                <div>
                    <p><strong>Waktu Pesanan:</strong></p>
                    <p>{{ $order->created_at->format('d-m-Y H:i') }}</p>
                </div>
            </div>
        </div>

        <div class="card">
            <h3>Daftar Produk</h3>

            <table>
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Varian</th>
                        <th>Jumlah</th>
                        <th>Harga</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($order->details as $detail)
                        <tr>
                            <td>{{ $detail->product_name }}</td>
                            <td>{{ $detail->variant ?? '-' }}</td>
                            <td>{{ $detail->quantity }}</td>
                            <td>Rp{{ number_format($detail->unit_price, 0, ',', '.') }}</td>
                            <td>Rp{{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="total">
                Total: Rp{{ number_format($order->total_price, 0, ',', '.') }}
            </div>
            @if ($order->payment_status === 'Menunggu Pembayaran')
                <form action="{{ route('kasir.konfirmasiPembayaran', $order->id) }}" method="POST"
                    style="margin-top: 25px;">
                    @csrf

                    <button type="submit" class="action-button">
                        Konfirmasi Pembayaran
                    </button>
                </form>
            @else
                <p style="margin-top:25px; color:green; font-weight:bold;">
                    ✓ Pembayaran Sudah Dikonfirmasi
                </p>

                @if ($order->order_status === 'Sedang Disiapkan')
                    <form action="{{ route('kasir.siapDiambil', $order->id) }}" method="POST" style="margin-top: 15px;">
                        @csrf
                        <button type="submit" class="action-button">Pesanan Siap Diambil</button>
                    </form>
                @elseif ($order->order_status === 'Siap Diambil')
                    <form action="{{ route('kasir.selesai', $order->id) }}" method="POST" style="margin-top: 15px;">
                        @csrf
                        <button type="submit" class="action-button">Selesaikan Pesanan</button>
                    </form>
                @elseif ($order->order_status === 'Selesai')
                    <p style="margin-top:10px; color:#555; font-weight:bold;">Pesanan sudah selesai.</p>
                @endif
            @endif
        </div>

    </div>

</body>

</html>
