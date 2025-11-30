<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bukti Penerimaan</title>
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
            margin: 30px auto; 
            padding: 20px; 
            background-color: #fff; 
            border-radius: 8px; 
            box-shadow: 0 2px 4px rgba(0,0,0,0.05); 
        }

        .header-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .header-row h2 { margin: 0; color: #2c5aa0; }

        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table th, table td { border: 1px solid #ddd; padding: 12px; text-align: left; vertical-align: top; }
        
        table th { background-color: #f2f2f2; font-weight: bold; color: #333; } 

        .btn { text-decoration: none; padding: 5px 10px; border-radius: 4px; color: white; font-size: 0.9em; display: inline-block; }
        .btn-blue { background-color: #2c5aa0; }
        .btn-green { background-color: #28a745; }
        .text-center { text-align: center; }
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
        
        @if(session('success'))
            <div style="background-color: #d4edda; color: #155724; padding: 15px; margin-bottom: 20px; border: 1px solid #c3e6cb; border-radius: 4px;">
                {{ session('success') }}
            </div>
        @endif

        <div class="header-row">
            <h2>Daftar Penerimaan Barang</h2>
            <a href="{{ url('/transaksi/penerimaan/create') }}" class="btn btn-green">+ Terima Barang</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th class="text-center">ID Penerimaan</th>
                    <th>Tanggal Diterima</th>
                    <th>Nomer Order (ID Pengadaan)</th>
                    <th>Barang</th>
                    <th class="text-center">Jumlah Barang Masuk</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $item)
                <tr>
                    <td class="text-center">{{ $item->{'id penerimaan'} ?? $item->{'ID Penerimaan'} }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->{'tanggal penerimaan'})->format('d-m-Y (H:i:s') }} WIB)</td>
                    <td class="text-center">{{ $item->{'id pesanan'} ?? $item->{'ID Pesanan'} }}</td>
                    <td>{{ $item->{'nama barang'} ?? $item->{'Nama Barang'} }}</td>
                    <td class="text-center fw-bold text-success">
                        + {{ $item->{'jumlah diterima'} ?? $item->{'Jumlah Diterima'} }} 
                    <small style="color: #666; font-weight: normal;">
                        {{ $item->{'nama satuan'} ?? $item->{'Nama Satuan'} }}
                    </small>
                    </td>
                    <td class="text-center">
                        <a href="{{ url('/transaksi/penerimaan/show/' . ($item->{'id penerimaan'} ?? $item->{'ID Penerimaan'})) }}" 
                           class="btn btn-blue">Detail</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted" style="padding: 30px;">
                        Belum ada riwayat penerimaan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</body>
</html>