<table border="1">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama kategori</th>
            <th>Nama items</th>
            <th>Nama supplier</th>
            <th>Harga</th>
            <th>Laba</th>
            <th>Harga jual</th>
        </tr>
    </thead>
    <tbody>
        @foreach($items as $index => $item)
            @php
                // Gabungkan nama kategori dengan pemisah koma
                $namaKategori = $item->kategoris->pluck('nama')->implode(', ');

                // Hitung harga jual (laba dalam persen dari harga_beli)
                $hargaJual = $item->harga_beli + ($item->harga_beli * $item->laba / 100);
            @endphp
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $namaKategori }}</td>
                <td>{{ $item->nama }}</td>
                <td>{{ $item->supplier }}</td>
                <td>{{ $item->harga_beli }}</td>
                <td>{{ $item->laba }}</td>
                <td>{{ round($hargaJual) }}</td>
            </tr>
        @endforeach
    </tbody>
</table>