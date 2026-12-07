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

        .status.paid {
            background: #d4edda;
            color: #155724;
        }

        .status.neutral {
            background: #e9ecef;
            color: #495057;
        }

        .alert {
            padding: 14px 18px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: bold;
        }

        .alert.success { background: #d4edda; color: #155724; }
        .alert.error { background: #f8d7da; color: #721c24; }
        .alert.warn { background: #fff3cd; color: #856404; }

        .tabs {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .tabs a {
            padding: 9px 15px;
            border-radius: 20px;
            background: white;
            color: #a90000;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
            border: 1px solid #e1e1e1;
        }

        .tabs a.active {
            background: #a90000;
            color: white;
            border-color: #a90000;
        }

        .pager {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 18px;
            font-size: 14px;
            color: #777;
        }

        .pager a {
            color: #a90000;
            font-weight: bold;
            text-decoration: none;
            margin-left: 12px;
        }
    </style>
</head>

<body>

    <header>
        <div>
            <h1>DKRIUK</h1>
            <p>FRIED CHICKEN | DASHBOARD KASIR</p>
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

        <div class="page-title">
            <h2>Daftar Pesanan</h2>
            <p>Kelola pembayaran dan proses pesanan pelanggan.</p>
        </div>

        @if (session('success'))
            <div class="alert success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert error">{{ session('error') }}</div>
        @endif

        @if ($ayam->isOut())
            <div class="alert error">Stok ayam matang habis. Pesanan berisi ayam belum bisa dikonfirmasi sampai dapur menambah stok.</div>
        @elseif ($ayam->isLow())
            <div class="alert warn">Stok ayam matang menipis: tersisa {{ \App\Models\StockItem::formatNumber($ayam->quantity) }} {{ $ayam->unit }}.</div>
        @endif

        <div class="tabs">
            @foreach ($tabs as $key => $label)
                <a href="{{ route('kasir.index', ['status' => $key]) }}" class="{{ $tab === $key ? 'active' : '' }}">
                    {{ $label }} ({{ $counts[$key] }})
                </a>
            @endforeach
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
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td>{{ $orders->firstItem() + $loop->index }}</td>
                            <td>{{ $order->order_code }}</td>
                            <td>{{ $order->customer_name }}</td>
                            <td>Rp{{ number_format($order->total_price, 0, ',', '.') }}</td>
                            <td>{{ $order->payment_method }}</td>
                            <td>
                                <span class="status {{ $order->isPaid() ? 'paid' : '' }}">
                                    {{ $order->payment_status }}
                                </span>
                                <span class="status neutral">
                                    {{ $order->order_status }}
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

        @if ($orders->hasPages())
            <div class="pager">
                <span>Halaman {{ $orders->currentPage() }} dari {{ $orders->lastPage() }}</span>
                <span>
                    @if (! $orders->onFirstPage())
                        <a href="{{ $orders->previousPageUrl() }}">Sebelumnya</a>
                    @endif
                    @if ($orders->hasMorePages())
                        <a href="{{ $orders->nextPageUrl() }}">Berikutnya</a>
                    @endif
                </span>
            </div>
        @endif

    </div>

</body>

</html>
