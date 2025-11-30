<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>
            SIMANIS - Barang
        </title>
        <link rel="stylesheet" href="../style.css">
    </head>
    <body>

        <nav>
            <div class="logo">
                <a href="{{ route('site.dashboard') }}" style="text-decoration: none; color: inherit;">
                    SIMANIS
                </a>
            </div>

            <ul>
                <li class="dropdown">
                    <a href="javascript:void(0)" class="dropbtn">Menu Barang:</a>
                    <div class="dropdown-content">
                        <a href="{{ route('master-admin.barang') }}">Barang</a>
                        <a href="{{ route('master-admin.barang-all') }}">Barang all</a>
                    </div>
                </li>
            </ul>
        </nav>

        <div class="container">
            <h1>Data Barang</h1>

            <table border="1">
                <thead>
                    <tr>
                        <th>Nomor Barang</th>
                        <th>Jenis Barang</th>
                        <th>Nama Barang</th>
                        <th>Harga Barang</th>
                        <th>Status</th>
                        <th>Satuan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($barangAll as $item)
                    <tr>
                        <td>{{ $item->{'Nomor Barang'} }}</td>
                        <td>{{ $item->{'Jenis Barang'} }}</td>
                        <td>{{ $item->{'Nama Barang'} }}</td>
                        <td>{{ $item->{'Harga Barang'} }}</td>
                        <td>{{ $item->{'Status'} }}</td>
                        <td>{{ $item->{'Satuan Barang'} }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="text-align: center;">
                            Tidak ada data barang.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
    </body>
</html>