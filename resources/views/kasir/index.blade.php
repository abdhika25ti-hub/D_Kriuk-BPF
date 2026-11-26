<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Kasir - DKRIUK</title>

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
        }

        header h1 {
            color: #ffcf35;
            font-size: 27px;
        }

        header p {
            font-size: 13px;
            margin-top: 5px;
        }

        .container {
            max-width: 1250px;
            margin: auto;
            padding: 35px 25px;
        }

        .page-title {
            margin-bottom: 25px;
        }

        .page-title h2 {
            color: #a90000;
            margin-bottom: 8px;
        }

        .table-wrapper {
            background: white;
            padding: 20px;
            border-radius: 12px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th,
        td {
            padding: 15px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        th {
            background: #fff3f3;
            color: #a90000;
        }

        .status {
            display: inline-block;
            padding: 7px 10px;
            border-radius: 6px;
            background: #fff3cd;
            color: #856404;
            font-size: 12px;
            font-weight: bold;
        }

        .detail-button {
            background: #a90000;
            color: white;
            padding: 8px 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #777;
        }
    </style>
</head>

<body>

    <header>
        <h1>DKRIUK</h1>
        <p>FRIED CHICKEN | DASHBOARD KASIR</p>
    </header>

    <div class="container">

        <div class="page-title">
            <h2>Daftar Pesanan</h2>
            <p>Kelola pembayaran dan proses pesanan pelanggan.</p>
        </div>

        <div class="table-wrapper">

            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Pesanan</th>
                        <th>Nama Pelanggan</th>
                        <th>Total</th>
                        <th>Pembayaran</th>
                        <th>Status Pesanan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $order->order_code }}</td>
                            <td>{{ $order->customer_name }}</td>
                            <td>Rp{{ number_format($order->total_price, 0, ',', '.') }}</td>
                            <td>{{ $order->payment_method }}</td>
                            <td>
                                <span class="status">
                                    {{ $order->payment_status }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('kasir.detail', $order->id) }}" class="detail-button"
                                    style="text-decoration:none; display:inline-block;">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty">
                                Belum ada pesanan masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>

    </div>

</body>

</html>
