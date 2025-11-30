<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Pengadaan</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f9f9f9; color: #333; }
        nav { background-color: #fff; padding: 15px 30px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); display: flex; justify-content: space-between; align-items: center; }
        nav h1 { margin: 0; font-size: 1.5em; color: #2c5aa0; font-weight: bold; letter-spacing: 1px; }
        nav ul { margin: 0; padding: 0; list-style: none; display: flex; align-items: center; }
        nav ul li a { padding: 10px 15px; text-decoration: none; color: #333; font-weight: bold; display: block; }
        nav ul li a:hover { color: orangered; background-color: #f2f2f2; }

        .container { max-width: 1000px; margin: 30px auto; padding: 30px; background-color: #fff; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .header-info { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #f2f2f2; padding-bottom: 20px; margin-bottom: 20px; }
        .header-left h2 { margin: 0 0 10px 0; color: #2c5aa0; }
        
        .header-table td { padding: 3px 15px 3px 0; border: none; color: #666; font-size: 0.95em; }
        .header-table strong { color: #333; }

        .header-right { text-align: right; }
        .total-tag { font-size: 0.9em; color: #666; display: block; margin-bottom: 5px; }
        .total-amount { font-size: 2em; color: #2c5aa0; font-weight: bold; margin: 0; }

        table.items { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table.items th, table.items td { border-bottom: 1px solid #eee; padding: 15px; text-align: left; vertical-align: middle; }
        table.items th { background-color: #f8f9fa; color: #555; font-weight: bold; text-transform: uppercase; font-size: 0.85em; letter-spacing: 0.5px; }
        table.items tr:last-child td { border-bottom: none; }

        .row-total td { font-weight: bold; color: #333; background-color: #fafafa; border-top: 2px solid #eee; }
        .grand-total td { color: #2c5aa0; font-size: 1.2em; background-color: #f0f4ff; border-top: 2px solid #cce5ff; }

        .btn-back { display: inline-block; margin-top: 30px; text-decoration: none; background-color: #6c757d; color: white; padding: 10px 20px; border-radius: 4px; font-weight: bold; transition: background 0.3s; font-size: 14px; }
        .btn-back:hover { background-color: #5a6268; }
        .badge { padding: 5px 10px; border-radius: 4px; font-size: 0.8em; font-weight: bold; display: inline-block; color: white; }
        .bg-warning { background-color: #ffc107; color: #333; }
        .bg-primary { background-color: #007bff; }
        .bg-success { background-color: #28a745; }
        .bg-danger { background-color: #dc3545; }
        .bg-secondary { background-color: #6c757d; }
    </style>
</head>
<body>

    <nav>
        <h1>SIMANIS</h1>
        <ul>
            <li><a href="{{ url('/') }}">Balik ke Dashboard</a></li>
        </ul>
    </nav>

    <div class="container">
        
        @php
            $status = 'UNKNOWN';
            $badgeClass = 'bg-secondary';
            switch ($header->status) {
                case 'P': $statu = 'PENDING'; $badgeClass = 'bg-warning'; break;
                case 'I': $status = 'DIPROSES'; $badgeClass = 'bg-primary'; break;
                case 'F': $status = 'SELESAI'; $badgeClass = 'bg-success'; break;
                case 'B': $status = 'DIBATALKAN'; $badgeClass = 'bg-danger'; break;
                default: $status = 'PENDING'; $badgeClass = 'bg-warning'; break;
            }
        @endphp

        <div class="header-info">
            <div class="header-left">
                <h2>Nota Pembelian Barang No.{{ $header->idPengadaan }}</h2>
                
                <table class="header-table">
                    <tr>
                        <td>Vendor</td>
                        <td>: <strong>{{ $header->nama_vendor }}</strong></td>
                    </tr>
                    <tr>
                        <td>Tanggal</td>
                        <td>: {{ \Carbon\Carbon::parse($header->timestamp)->format('d-m-Y (H:i:s)') }} WIB</td>
                    </tr>
                    <tr>
                        <td>Status</td>
                        <td>: <span class="badge {{ $badgeClass }}">{{ $status }}</span></td>
                    </tr>
                </table>
            </div>
            
            <div class="header-right">
                <span class="total-tag">Tagihan</span>
                <h3 class="total-amount">Rp{{ number_format($header->total_nilai) }}</h3>
            </div>
        </div>

        <table class="items">
            <thead>
                <tr>
                    <th width="40%">Nama Barang</th>
                    <th width="15%" style="text-align: center;">Jumlah</th>
                    <th width="20%" style="text-align: right;">Harga Satuan</th>
                    <th width="25%" style="text-align: right;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($details as $d)
                <tr>
                    <td>{{ $d->nama_barang }}</td>
                    <td style="text-align: center;">
                        {{ $d->jumlah }} 
                        <small class="text-muted">{{ $d->nama_satuan }}</small>
                    </td>
                    <td style="text-align: right;">Rp{{ number_format($d->harga_satuan) }}</td>
                    <td style="text-align: right; font-weight: bold;">Rp{{ number_format($d->sub_total) }}</td>
                </tr>
                @endforeach

                <tr class="row-total">
                    <td colspan="3" class="text-right">Subtotal Keseluruhan</td>
                    <td style="text-align: right;">Rp{{ number_format($header->subtotal_nilai) }}</td>
                </tr>
                <tr class="row-total">
                    <td colspan="3" class="text-right">PPN 10%</td>
                    <td style="text-align: right;">Rp{{ number_format($header->ppn) }}</td>
                </tr>
                <tr class="grand-total">
                    <td colspan="3" class="text-right">Grand Total</td>
                    <td style="text-align: right;">Rp{{ number_format($header->total_nilai) }}</td>
                </tr>
            </tbody>
        </table>

        <a href="{{ url('/transaksi/pengadaan') }}" class="btn-back">&laquo; Kembali ke Daftar Pengadaan</a>

    </div>

</body>
</html>