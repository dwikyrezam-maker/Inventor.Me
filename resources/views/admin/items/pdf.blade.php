<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Data Barang</title>

    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid black;
            padding: 6px;
            font-size: 12px;
        }
        h2 {
            text-align: center;
            margin-bottom: 0;
        }
        .header {
            text-align: center;
            font-size: 14px;
        }
    </style>
</head>
<body>

<h2>Laporan Data Barang</h2>
<div class="header">Tanggal cetak: {{ date('d-m-Y') }}</div>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Supplier</th>
            <th>Stok</th>
            <th>Harga</th>
        </tr>
    </thead>

    <tbody>
        @foreach($items as $i => $item)
        <tr>
            <td>{{ $i+1 }}</td>
            <td>{{ $item->nama }}</td>
            <td>{{ $item->category->nama ?? '-' }}</td>
            <td>{{ $item->supplier->nama ?? '-' }}</td>
            <td>{{ $item->stok }}</td>
            <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
