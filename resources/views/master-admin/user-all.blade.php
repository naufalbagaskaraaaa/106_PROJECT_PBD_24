<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>
            SIMANIS - Data User (all)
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
                    <a href="javascript:void(0)" class="dropbtn">Menu User:</a>
                    <div class="dropdown-content">
                        <a href="{{ route('master-admin.user') }}">User</a>
                        <a href="{{ route('master-admin.user-all') }}">User all</a>
                        <a href="{{ route('site.dashboard') }}">Balik ke dashboard</a>
                    </div>
                </li>
            </ul>
        </nav>

        <div class="container">
            <h1>Data User all</h1>

            <table border="1">
                <thead>
                    <tr>
                        <th>ID Pegawai</th>
                        <th>Nama Pegawai</th>
                        <th>Jabatan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($userAll as $item)
                    <tr>
                        <td>{{ $item->{'nomor pegawai'} }}</td>
                        <td>{{ $item->{'nama pegawai'} }}</td>
                        <td>{{ $item->{'pekerjaan'} }}</td>
                        <td>{{ $item->{'status'} }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="text-align: center;">
                            Tidak ada data user yang aktif,
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
    </body>
</html>