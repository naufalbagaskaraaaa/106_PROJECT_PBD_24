<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>
            SIMANIS - Margin Penjualan (all)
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
                    <a href="javascript:void(0)" class="dropbtn">Menu Margin:</a>
                    <div class="dropdown-content">
                        <a href="{{ route('master-admin.margin') }}">Margin</a>
                        <a href="{{ route('master-admin.margin-all') }}">Margin all</a>
                        <a href="{{ route('site.dashboard') }}">Balik ke dashboard</a>
                    </div>
                </li>
            </ul>
        </nav>

        <div class="container">
            <h1>Data Margin Penjualan all</h1>

            <table border="1">
                <thead>
                    <tr>
                        <th>ID margin</th>
                        <th>Persentase</th>
                        <th>Status</th>
                        <th>Pegawai</th>
                        <th>Tanggal dibuat</th>
                        <th>Tanggal Diubah</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($marginAll as $item)
                    <tr>
                        <td>{{ $item->{'id margin'} }}</td>
                        <td>
                            {{ number_format($item->{'persentase'} * 100, 0) }}%
                        </td>
                        <td>{{ $item->{'status'} }}</td>
                        <td>{{ $item->{'karyawan'} }}</td>
                        <td>
                            {{ \Carbon\Carbon::parse($item->{'tanggal dibuat'})->format('d-m-Y (H:i:s') }} WIB)
                        </td>
                        <td>
                            @if($item->{'tanggal diubah'} == 'data margin belum pernah diubah')
                                <span class="fst-italic" style="color: #9ca3af;">
                                    {{ $item->{'tanggal diubah'} }}
                                </span>
                            @else
                                {{ \Carbon\Carbon::parse($item->{'tanggal diubah'})->format('d-m-Y (H:i:s)') }} WIB
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="text-align: center;">
                            Tidak ada data margin penjualan yang aktif.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
    </body>
</html>