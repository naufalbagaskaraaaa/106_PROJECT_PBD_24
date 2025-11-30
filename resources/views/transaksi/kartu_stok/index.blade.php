<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kartu Stok Barang</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f9f9f9; color: #333; }
        
        nav { 
            background-color: #fff; 
            padding: 15px 30px; 
            box-shadow: 0 2px 4px rgba(0,0,0,0.1); 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: 30px;
        }
        
        nav h1 { margin: 0; font-size: 1.5em; color: #2c5aa0; }
        nav ul { margin: 0; padding: 0; list-style: none; display: flex; align-items: center; }
        nav ul li a { padding: 10px 15px; text-decoration: none; color: #333; font-weight: bold; display: block; }
        nav ul li a:hover { color: orangered; background-color: #f2f2f2; }

        .container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }

        .card { background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        .header-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .header-row h2 { margin: 0; color: #2c5aa0; }

        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table th, table td { padding: 12px 15px; border-bottom: 1px solid #eee; text-align: left; font-size: 0.95em; }
        table th { background-color: #f8f9fa; color: #555; font-weight: bold; text-transform: uppercase; font-size: 0.85em; }
        
        .text-success { color: #28a745; font-weight: bold; }
        .text-danger { color: #dc3545; font-weight: bold; }
        .bg-light { background-color: #f8f9fa; font-weight: bold; color: #333; }

        .badge { padding: 4px 8px; border-radius: 4px; font-size: 0.75em; font-weight: bold; text-transform: uppercase; }
        .badge-in { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .badge-out { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }

        .text-center { text-align: center; }
        .text-end { text-align: right; }

        .dropdown-content {
    display: none;
    position: absolute;
    background-color: #f9f9f9;
    min-width: 160px;
    box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
    z-index: 1;
}

.dropdown-content {
    display: none;
    position: absolute;
    background-color: #f9f9f9;
    min-width: 160px;
    box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
    z-index: 1;
}

.dropdown-content a {
    color: black;
    padding: 12px 16px;
    text-decoration: none;
    display: block;
    text-align: left;
}

.dropdown-content a:hover {
    background-color: #f1f1f1;
}


.dropdown:hover .dropdown-content {
    display: block;
}

        .dropdown-tindakan {
        width: 100%; 
        box-sizing: border-box; 
        }
    </style>
</head>
<body>

    <nav>
        <h1>SIMANIS</h1>
        <ul>
            <li class="dropdown">
            <a href="javascript:void(0)" class="dropbtn">Menu Transaksi:</a>
                <div class="dropdown-content">
                    <a href="{{ route('transaksi.pengadaan.index') }}">Pengadaan</a>
                    <a href="{{ route('transaksi.penerimaan.index') }}">Penerimaan</a>
                    <a href="{{ route('transaksi.penjualan.index') }}">Penjualan</a>
                    <a href="{{ route('transaksi.kartu_stok.index') }}">Kartu Stok</a>
                    <a href="{{ url('/') }}">Balik ke Dashboard</a>
                </div>
            </li>
        </ul>
    </nav>

    <div class="container">
        <div class="card">
            <div class="header-row">
                <h2>Kartu Stok</h2>
                </div>

            <table>
                <thead>
                    <tr>
                        <th>ID Kartu stok</th>
                        <th>Tanggal Dibuat</th>
                        <th>Nama Barang</th>
                        <th class="text-center">Jenis Transaksi</th>
                        <th class="text-end">Barang Masuk</th>
                        <th class="text-end">Barang Keluar</th>
                        <th class="text-end">Sisa Stok</th>
                        <th>Nomer Order</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $d)
                    <tr>
                        <td>{{ $d->idKartu_stok }}</td>
                        
                        <td>
                            {{ \Carbon\Carbon::parse($d->created_at)->format('d-m-Y (H:i:s') }} WIB)
                        </td>
                        
                        <td style="font-weight: bold;">{{ $d->nama_barang }}</td>
                        
                        <td class="text-center">
                            @if(strtolower($d->jenis_transaksi) == 'm')
                                <span class="badge badge-in">Penerimaan
                                    <br>(Masuk)
                                </span>
                            @else
                                <span class="badge badge-out">Penjualan
                                    <br>(Keluar)
                                </span>
                            @endif
                        </td>

                        <td class="text-end">
                            @if($d->masuk > 0)
                                <span class="text-success">+ {{ $d->masuk }} {{ $d->nama_satuan }}</span>
                            @else
                                <span style="color: #ccc;">-</span>
                            @endif
                        </td>

                        <td class="text-end">
                            @if($d->keluar > 0)
                                <span class="text-danger">- {{ $d->keluar }} {{ $d->nama_satuan }}</span>
                            @else
                                <span style="color: #ccc;">-</span>
                            @endif
                        </td>

                        <td class="text-end bg-light">
                            {{ $d->stock }} <small>{{ $d->nama_satuan }}</small>
                        </td>

                        <td style="font-size: 0.85em; color: #666;">
                            @if(strtolower($d->jenis_transaksi) == 'm')
                                ID Penerimaan No.{{ $d->idTransaksi }}
                            @else
                                ID Pengadaan No.{{ $d->idTransaksi }}
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center" style="padding: 40px; color: #999;">
                            Belum ada data yang masuk.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>