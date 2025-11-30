<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Pengadaan</title>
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
        .container { max-width: 1200px; margin: 30px auto; padding: 20px; background-color: #fff; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table th, table td { border: 1px solid #ddd; padding: 12px; text-align: left; vertical-align: top; }
        table th { background-color: #f2f2f2; font-weight: bold; }
        .btn { text-decoration: none; padding: 5px 10px; border-radius: 4px; color: white; font-size: 0.9em; }
        .btn-blue { background-color: #2c5aa0; }
        .btn-green { background-color: #28a745; }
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
        <div style="display: flex; justify-content: space-between; align-items: center; color: #2c5aa0">
            <h2>Daftar Pengadaan</h2>
            <a href="{{ url('/transaksi/pengadaan/create') }}" class="btn btn-green">+ Buat Baru</a>
        </div>

        @if(session('success'))
            <div style="background-color: #d4edda; color: #155724; padding: 15px; margin-bottom: 20px; 
            border: 1px solid #c3e6cb; border-radius: 4px;">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div style="background-color: #f8d7da; color: #721c24; padding: 15px; margin-bottom: 20px; 
            border: 1px solid #f5c6cb; border-radius: 4px;">
                {{ session('error') }}
            </div>
        @endif

        <div class="card-body">
        
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">

            <div style="display: flex; gap: 10px;">
                
                <form action="{{ url('/transaksi/pengadaan') }}" method="GET">
                    <select name="status" onchange="this.form.submit()" 
                            style="padding: 8px 15px; border: 1px solid #ccc; border-radius: 4px; background-color: white; 
                            color: #333; cursor: pointer; font-size: 14px;">
                        <option value="">-- Status --</option>
                        <option value="I, P" {{ request('status') == 'I, P' ? 'selected' : '' }}>Dalam Proses</option>
                        <option value="F" {{ request('status') == 'F' ? 'selected' : '' }}>Selesai</option>
                        <option value="B" {{ request('status') == 'B' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                </form>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Id Pengadaan</th>
                    <th>Vendor</th>
                    <th>Pegawai</th>
                    <th>Barang</th>
                    <th>Jumlah</th>
                    <th>Harga Satuan</th>
                    <th>Subtotal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $item)
                <tr>
                    <td>{{ $item->{'id pesanan'} ?? $item->{'ID Pesanan'} }}</td>
                    <td>{{ $item->{'nama vendor'} ?? $item->{'Nama Vendor'} }}</td>
                    <td>{{ $item->{'pelanggan'} ?? $item->{'Pelanggan'} }}</td>
                    <td>{{ $item->{'nama barang'} ?? $item->{'Nama Barang'} }}</td>
                    <td style="text-align: center;">
                        {{ $item->{'jumlah dipesan'} ?? $item->{'Jumlah Dipesan'} }} 
                        <small class="text-muted">{{ $item->nama_satuan }}</small>
                    </td>
                    <td style="text-align: right;">Rp{{ number_format($item->{'harga satuan'} ?? $item->{'Harga Satuan'}) }}</td>
                    <td style="text-align: right;">Rp{{ number_format($item->{'subtotal'} ?? $item->{'Subtotal'}) }}</td>
                    <td>{{ $item->{'status_teks'} ?? $item->{'Status_Teks'} }}</td>
                    <td class="text-center">
                        <div style="display: flex; justify-content: center; gap: 5px;">
                            <a href="{{ url('/transaksi/pengadaan/show/' . ($item->{'id pesanan'} ?? $item->{'ID Pesanan'})) }}" 
                            class="btn btn-blue" style="font-size: 0.8em; padding: 5px 10px;">
                            Detail
                            </a>

                        @php 
                            $statusCode = $item->status_kode ?? ''; 
                        @endphp

                        @if( $statusCode == 'P' )
                            <form action="{{ url('/transaksi/pengadaan/cancel/' . ($item->{'id pesanan'} ?? $item->{'ID Pesanan'})) }}" 
                            method="POST" 
                            onsubmit="return confirm('Yakin ingin membatalkan pesanan ini? Status akan berubah menjadi BATAL.');">
                            @csrf
                            <button type="submit" class="btn btn-danger" style="font-size: 0.8em; padding: 5px 10px; background-color: 
                            #dc3545; border: none; color: white; border-radius: 4px; cursor: pointer;">
                                Batalkan
                            </button>
                            </form>
                        @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" style="text-align: center;">Belum ada data pengadaan</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</body>
</html>