<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Kategori {{$data->kode}}</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 12px; color: #000; }
        h2 { margin: 0 0 8px 0; }
        h3 { margin: 14px 0 4px 0; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th, table.data td { border: 1px solid #444; padding: 4px 6px; text-align: left; }
        table.data th { background-color: #eeeeee; }
        .footer { position: fixed; bottom: 0; left: 0; right: 0; text-align: center; font-size: 10px; color: #444; }
    </style>
</head>

<body>
    <h2>Kategori Item</h2>
    <p>
        Nama Kategori: <b>{{$data->nama}}</b><br>
        Kode Kategori: <b>{{$data->kode}}</b>
    </p>

    <h3>Daftar Item</h3>
    <table class="data">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama</th>
                <th>Jenis</th>
                <th>Harga Beli</th>
                <th>Harga Jual</th>
                <th>Supplier</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data->items as $index => $item)
            <tr>
                <td>{{$index + 1}}</td>
                <td>{{$item->kode}}</td>
                <td>{{$item->nama}}</td>
                <td>{{$item->jenis}}</td>
                <td>{{number_format($item->harga_beli, 0, ',', '.')}}</td>
                <td>{{number_format(round($item->harga_beli + $item->harga_beli * $item->laba / 100), 0, ',', '.')}}</td>
                <td>{{$item->supplier}}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7">Belum ada item pada kategori ini</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: {{$printed_at->format('d-m-Y H:i:s')}}
    </div>
</body>

</html>
