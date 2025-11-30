<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Penjualan</title>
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

        .container { 
            max-width: 1200px; 
            margin: 0 auto; 
            padding: 20px; 
            background-color: #fff; 
            border-radius: 8px; 
            box-shadow: 0 2px 4px rgba(0,0,0,0.05); 
        }

        .header-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .header-row h2 { margin: 0; color: #2c5aa0; }

        .btn { text-decoration: none; padding: 8px 15px; border-radius: 4px; color: white; font-size: 0.9em; display: inline-block; font-weight: bold; }
        .btn-green { background-color: #28a745; }
        .btn-blue { background-color: #2c5aa0; }
        .btn:hover { opacity: 0.9; }

        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table th, table td { border: 1px solid #ddd; padding: 12px; text-align: left; vertical-align: middle; }
        
        table th { background-color: #f2f2f2; font-weight: bold; color: #333; text-transform: uppercase; font-size: 0.85em; }
        
        .text-center { text-align: center; }
        .text-end { text-align: right; }
        .fw-bold { font-weight: bold; }
        .text-muted { color: #999; }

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
        
        <div class="header-row">
            <h2>Daftar Penjualan</h2>
            <a href="{{ url('/transaksi/penjualan/create') }}" class="btn btn-green">+ Tambah Penjualan</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th class="text-center">ID Pengadaan</th>
                    <th>Tanggal Dibuat</th>
                    <th>Pegawai</th>
                    <th>Barang</th>
                    <th class="text-center">Jumlah</th>
                    <th class="text-center">Harga</th>
                    <th class="text-center">Subtotal</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $item)
                <tr>
                    <td class="text-center fw-bold">
                        {{ $item->{'id nota'} ?? $item->{'ID Nota'} }}
                    </td>
                    
                    <td>
                        {{ \Carbon\Carbon::parse($item->{'tanggal transaksi'} ?? $item->{'Tanggal Transaksi'})->format('d-m-Y H:i') }}
                    </td>

                    <td>
                        {{ $item->{'karyawan'} ?? $item->{'Karyawan'} }}
                    </td>

                    <td>
                        {{ $item->{'nama barang'} ?? $item->{'Nama Barang'} }}
                    </td>

                    <td>
                        {{ $item->{'jumlah penjualan'} ?? $item->{'Jumlah Penjualan'} }} 
                        <small>
                        {{ $item->{'satuan'} ?? $item->{'Satuan'} }}
                        </small>
                    </td>

                    <td class="text-end">
                        Rp{{ number_format($item->{'harga satuan'} ?? $item->{'Harga Satuan'}) }}
                    </td>

                    <td class="text-end fw-bold">
                        Rp{{ number_format($item->{'subtotal'} ?? $item->{'Subtotal'}) }}
                    </td>

                    <td class="text-center">
                        <a href="{{ url('/transaksi/penjualan/show/' . ($item->{'id nota'} ?? $item->{'ID Nota'})) }}" class="btn btn-blue">
                            Detail
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center text-muted" style="padding: 30px;">
                        Belum ada transaksi penjualan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</body>
</html>