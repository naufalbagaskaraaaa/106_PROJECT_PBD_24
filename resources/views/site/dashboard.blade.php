<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>
            PROJECT_PDB_PRAK
        </title>
        <link rel="stylesheet" href="../style.css">
    </head>
    <body>

        <nav>
            <div class="logo" style="font-family: Arial, sans-serif; padding: 0; background-color: #f9f9f9; 
                margin: 0; font-size: 1.5em; color: #2c5aa0;">
                INI DASHBOARD MASTER ADMIN
            </div>

            <ul>
                <li class="dropdown">
                    <a href="javascript:void(0)" class="dropbtn">Data Master</a>
                    
                    <div class="dropdown-content">
                        <a href="{{ route('master-admin.barang') }}">Barang</a>
                        <a href="{{ route('master-admin.vendor') }}">Vendor</a>
                        <a href="{{ route('master-admin.satuan') }}">Satuan</a>
                        <a href="{{ route('master-admin.user') }}">User</a>
                        <a href="{{ route('master-admin.margin') }}">Margin</a>
                    </div>
                </li>

                <li class="nav-item d-flex align-items-center mx-2">|</li>

                <li class="dropdown">
                    <a href="javascript:void(0)" class="dropbtn"> Menu Transaksi</a>
                    
                    <div class="dropdown-content">
                        <a href="{{ route('transaksi.pengadaan.index') }}">Pengadaan</a>
                        <a href="{{ route('transaksi.penerimaan.index') }}">Penerimaan</a>
                        <a href="{{ route('transaksi.penjualan.index') }}">Penjualan</a>
                        <a href="{{ route('transaksi.kartu_stok.index') }}">Kartu Stok</a>
                    </div>
                </li>
            </ul>
            </nav>

        <div class="container mt-4 p-4 shadow-sm rounded" style="background: #fff;">
        <h2>
            Hai Cantik Welcome to SIMANIS<br>
            Sistem Informasi Manajemen Inventaris
        </h2>
        <p style="color: #4b5563; font-size: 1rem;">
            Ini adalah halaman dashboard Master Admin.<br> Silakan gunakan menu dropdown diatas untuk mengakses layanan SIMANIS.
        </p>

        </div>
    </body>
</html>