<!DOCTYPE html>
<html>
<head>
    <title>Detail Kategori - {{ $kategori->nama }}</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }
        .header {
            margin-bottom: 20px;
        }
        .header table {
            width: 100%;
            border: none;
        }
        .header td {
            padding: 4px 0;
            border: none;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table.data-table th, table.data-table td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }
        table.data-table th {
            background-color: #f2f2f2;
        }
        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            font-size: 10px;
            color: #555;
            border-top: 1px solid #ccc;
            padding-top: 5px;
            text-align: right;
        }
    </style>
</head>
<body>

    <div class="header">
        <h2>Detail Master Kategori</h2>
        <table>
            <tr>
                <td width="150"><strong>Kode Kategori</strong></td>
                <td>: {{ $kategori->kode }}</td>
            </tr>
            <tr>
                <td><strong>Nama Kategori</strong></td>
                <td>: {{ $kategori->nama }}</td>
            </tr>
        </table>
    </div>

    <h4>Daftar Item pada Kategori Ini:</h4>
    <table class="data-table">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th>Kode Item</th>
                <th>Nama Item</th>
                <th>Supplier</th>
                <th>Harga</th>
                <th>Laba</th>
                <th>Harga Jual</th>
            </tr>
        </thead>
        <tbody>
            @forelse($kategori->items as $index => $item)
                @php
                    $hargaJual = $item->harga + ($item->harga * $item->laba / 100); // Sesuaikan rumus harga jual
                @endphp
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->kode }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->supplier }}</td>
                    <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                    <td>{{ $item->laba }}%</td>
                    <td>Rp {{ number_format($hargaJual, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center;">Tidak ada item dalam kategori ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: {{ $tanggalCetak }}
    </div>

</body>
</html>