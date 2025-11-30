<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>
            SIMANIS - Barang (all)
        </title>
        <link rel="stylesheet" href="../style.css">
    </head>
    <body>

        <nav>
            <div class="logo">
                <a href="{{ route('site.dashboard') }}" style="text-decoration: none; color: inherit;
                margin: 0; font-size: 1.5em; color: #2c5aa0;">
                    SIMANIS
                </a>
            </div>

            <ul>
                <li class="dropdown">
                    <a href="javascript:void(0)" class="dropbtn">Menu Barang:</a>
                    <div class="dropdown-content">
                        <a href="{{ route('master-admin.barang') }}">Barang</a>
                        <a href="{{ route('master-admin.barang-all') }}">Barang all</a>
                        <a href="{{ route('site.dashboard') }}">Balik ke dashboard</a>
                    </div>
                </li>
            </ul>
        </nav>

        <div class="container">
            <h1>Data Barang all</h1>

            <table border="1">
                <thead>
                    <tr>
                        <th>Nomor Barang</th>
                        <th>Jenis</th>
                        <th>Nama</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th>Satuan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($barangAll as $item)
                    <tr>
                        <td>{{ $item->{'nomor barang'} }}</td>
                        <td>{{ $item->{'jenis barang'} }}</td>
                        <td>{{ $item->{'nama barang'} }}</td>
                        <td>{{ $item->{'harga barang'} }}</td>
                        <td>{{ $item->{'status'} }}</td>
                        <td>{{ $item->{'satuan barang'} }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="text-align: center;">
                            Tidak ada data barang yang aktif.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
    </body>
</html>