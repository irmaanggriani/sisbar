<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: center; }
        th { background: #ddd; }
        h2 { text-align: center; }
    </style>
</head>
<body>

    <h2>Laporan Stok Barang</h2>

    <table>
        <thead>
            <tr>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Stok Akhir</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $p)
                <tr>
                    <td>{{ $p->jenis_produk }}</td>
                    <td>{{ $p->category->name ?? '-' }}</td>
                    <td>{{ $p->quantity }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
