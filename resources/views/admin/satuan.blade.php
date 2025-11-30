<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>
            SIMANIS - Satuan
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
                    <a href="javascript:void(0)" class="dropbtn">Menu Satuan:</a>
                    <div class="dropdown-content">
                        <a href="{{ route('master-admin.satuan') }}">Satuan</a>
                        <a href="{{ route('master-admin.satuan-all') }}">Satuan all</a>
                    </div>
                </li>
            </ul>
        </nav>

        <div class="container">
            <h1>Data Satuan</h1>

            <table border="1">
                <thead>
                    <tr>
                        <th>ID Satuan</th>
                        <th>Nama Satuan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($satuan as $item)
                    <tr>
                        <td>{{ $item->{'ID Satuan'} }}</td>
                        <td>{{ $item->{'Nama Satuan'} }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="text-align: center;">
                            Tidak ada data satuan
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
    </body>
</html>