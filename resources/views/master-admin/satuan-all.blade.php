<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>
            SIMANIS - Satuan (all)
        </title>
        <link rel="stylesheet" href="../style.css">
    </head>
    <body>

        <nav>
            <div class="logo">
                <a href="{{ route('site.dashboard') }}" style="text-decoration: none; color: inherit;
                margin: 0; font-size: 1.5em; color: #2c5aa0;"">
                    SIMANIS
                </a>
            </div>

            <ul>
                <li class="dropdown">
                    <a href="javascript:void(0)" class="dropbtn">Menu Satuan:</a>
                    <div class="dropdown-content">
                        <a href="{{ route('master-admin.satuan') }}">Satuan</a>
                        <a href="{{ route('master-admin.satuan-all') }}">Satuan all</a>
                        <a href="{{ route('site.dashboard') }}">Balik ke dashboard</a>
                    </div>
                </li>
            </ul>
        </nav>

        <div class="container">
            <h1>Data Satuan all</h1>

            <table border="1">
                <thead>
                    <tr>
                        <th>ID Satuan</th>
                        <th>Nama Satuan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($satuanAll as $item)
                    <tr>
                        <td>{{ $item->{'id satuan'} }}</td>
                        <td>{{ $item->{'nama satuan'} }}</td>
                        <td>{{ $item->{'status'} }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="text-align: center;">
                            Tidak ada data satuan yang aktif.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
    </body>
</html>