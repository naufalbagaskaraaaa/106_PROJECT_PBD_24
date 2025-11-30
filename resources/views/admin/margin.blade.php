<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>
            SIMANIS - Margin Penjualan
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
                    <a href="javascript:void(0)" class="dropbtn">Menu Margin:</a>
                    <div class="dropdown-content">
                        <a href="{{ route('master-admin.margin') }}">Margin</a>
                        <a href="{{ route('master-admin.margin-all') }}">Margin all</a>
                    </div>
                </li>
            </ul>
        </nav>

        <div class="container">
            <h1>Data Margin Penjualan</h1>

            <table border="1">
                <thead>
                    <tr>
                        <th>ID Margin</th>
                        <th>Persentase</th>
                        <th>Karyawan</th>
                        <th>Tanggal Dibuat</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($margin as $item)
                    <tr>
                        <td>{{ $item->{'ID Margin'} }}</td>
                        <td>{{ $item->{'Persentase'} }}</td>
                        <td>{{ $item->{'Karyawan'} }}</td>
                        <td>{{ $item->{'Tanggal Dibuat'} }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="text-align: center;">
                            Tidak ada data margin penjualan
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
    </body>
</html>