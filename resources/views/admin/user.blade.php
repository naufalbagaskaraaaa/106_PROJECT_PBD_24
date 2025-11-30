<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>
            SIMANIS - Data User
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
                    <a href="javascript:void(0)" class="dropbtn">Menu User:</a>
                    <div class="dropdown-content">
                        <a href="{{ route('master-admin.user') }}">User</a>
                        <a href="{{ route('master-admin.user-all') }}">User all</a>
                    </div>
                </li>
            </ul>
        </nav>

        <div class="container">
            <h1>Data User</h1>

            <table border="1">
                <thead>
                    <tr>
                        <th>Nomor Pegawai</th>
                        <th>Nama Pegawai</th>
                        <th>Pekerjaan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($user as $item)
                    <tr>
                        <td>{{ $item->{'Nomor Pegawai'} }}</td>
                        <td>{{ $item->{'Nama Pegawai'} }}</td>
                        <td>{{ $item->{'Pekerjaan'} }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="text-align: center;">
                            Tidak ada data user
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
    </body>
</html>