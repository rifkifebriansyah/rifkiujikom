<!DOCTYPE html>
<html>
<head>
    <title>Struk Penjualan</title>
    <style>
        body {
            font-family: monospace;
            font-size: 12px;
        }
        .struk {
            width: 270px; /* PAS UNTUK PRINTER 58mm */
            margin: 0 auto;
        }
        .center {
            text-align: center;
        }
        .line {
            border-bottom: 1px dashed #000;
            margin: 8px 0;
        }
        table {
            width: 100%;
        }
        td {
            vertical-align: top;
        }
        .right {
            text-align: right;
        }
        .bold {
            font-weight: bold;
        }
    </style>
</head>
<body onload="window.print()">
<div class="struk">
    <div class="center">
        <strong>RIFKI MADURA</strong><br>
        Jl. KOPO No. 12<br>
        Telp: 0812-3456-7890
    </div>
    <div class="line"></div>
    <table>
        <tr>
            <td>Kode</td>
            <td>: {{ $penjualan->kode_transaksi }}</td>
        </tr>
        <tr>
            <td>Tanggal</td>
            <td>: {{ $penjualan->tanggal }}</td>
        </tr>
    </table>
    <div class="line"></div>
    <table>
        @foreach($penjualan->items as $item)
        <tr>
            <td colspan="2">{{ $item->nama_produk }}</td>
        </tr>
        <tr>
            <td>{{ $item->qty }} x {{ number_format($item->harga) }}</td>
            <td class="right">{{ number_format($item->total) }}</td>
        </tr>
        @endforeach
    </table>
    <div class="line"></div>
    <table>
        <tr>
            <td>Subtotal</td>
            <td class="right">{{ number_format($penjualan->subtotal) }}</td>
        </tr>
        <tr>
            <td>Diskon ({{ $penjualan->diskon_persen }}%)</td>
            <td class="right">- {{ number_format($penjualan->subtotal * $penjualan->diskon_persen/100) }}</td>
        </tr>
        <tr class="bold">
            <td>Total</td>
            <td class="right">{{ number_format($penjualan->total) }}</td>
        </tr>
    </table>
    <div class="line"></div>
    <div class="center">
        Terima Kasih<br>
        *** Barang yang sudah dibeli tidak dapat ditukar ***
    </div>
</div>
</body>
</html>
