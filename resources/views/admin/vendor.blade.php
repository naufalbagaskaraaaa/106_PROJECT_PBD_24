<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>
            SIMANIS - Vendor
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
                    <a href="javascript:void(0)" class="dropbtn">Menu Vendor:</a>
                    <div class="dropdown-content">
                        <a href="{{ route('master-admin.vendor') }}">Vendor</a>
                        <a href="{{ route('master-admin.vendor-all') }}">Vendor all</a>
                    </div>
                </li>
            </ul>
        </nav>

        <div class="container">
            <h1>Data Vendor</h1>

            <table border="1">
                <thead>
                    <tr>
                        <th>Nama Vendor</th>
                        <th>Badan Hukum</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($vendor as $item)
                    <tr>
                        <td>{{ $item->{'Nama Vendor'} }}</td>
                        <td>{{ $item->{'Badan Hukum'} }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="text-align: center;">
                            Tidak ada data vendor
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
    </body>
</html>