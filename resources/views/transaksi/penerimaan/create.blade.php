<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Penerimaan Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f9f9f9; font-family: Arial, sans-serif; }
        nav { background: white; padding: 15px 30px; margin-bottom: 30px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); display: flex; justify-content: space-between; align-items: center; }
        nav h1 { margin: 0; color: #2c5aa0; font-weight: bold; font-size: 1.5em; letter-spacing: 1px; }
        .card { border: none; box-shadow: 0 2px 5px rgba(95, 90, 90, 0.05); }
        .btn-add { background: #28a745; color: #f9f9f9; font-weight: bold; border:none; padding: 8px 15px; border-radius: 4px; }
        .stok-info { font-size: 0.8em; color: #666; }
        .btn-lg { background-color: #2c5aa0; width: 100%; margin-top: 20px; }
        table { width: 100%; margin-top: 10px; border-collapse: collapse; }
        th { text-align: left; background: #eee; padding: 10px; }
    </style>
</head>
<body>

    <div class="container" style="max-width: 900px;">
        
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="card p-4">
            <h4 class="mb-4 text-primary fw-bold">Form Penerimaan Barang</h4>

            <form action="{{ url('/transaksi/penerimaan/store') }}" method="POST">
                @csrf
                
                <div class="mb-4 bg-light p-3 rounded border">
                    <label class="fw-bold mb-2">Pilih Nomor Order Barang:</label>
                    <select name="id_pengadaan" class="form-select" onchange="window.location.href='?id_po='+this.value" required>
                        <option value="">-- Nomer Order Barang --</option>
                        @foreach($pos as $p)
                            <option value="{{ $p->idPengadaan }}" {{ $selectedId == $p->idPengadaan ? 'selected' : '' }}>
                                #{{ $p->idPengadaan }} - {{ $p->nama_vendor }} ({{ $p->timestamp }})
                            </option>
                        @endforeach
                    </select>
                </div>

                @if(count($items) > 0)
                    <div class="mb-3">
                        <label class="fw-bold">Daftar Barang yang dipesan:</label>
                        <table class="table table-bordered mt-2">
                            <thead class="table-dark text-center">
                                <tr>
                                    <th>Nama Barang</th>
                                    <th width="25%">Jumlah Barang (Stok)</th>
                                    <th width="25%">Jumlah Dipesan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($items as $item)
                                <tr>
                                    <td class="align-middle">
                                        {{ $item->nama_barang }}
                                        <input type="hidden" name="barang_id[]" value="{{ $item->idBarang }}">
                                    </td>
                                    
                                    <td class="text-center align-middle fw-bold">
                                        <span class="qty-awal" data-original="{{ $item->qty_pesan }}">
                                            {{ $item->qty_pesan }}
                                        </span>
                                    </td>
                                    
                                    <td>
                                        <input type="number" name="jumlah_terima[]" 
                                               class="form-control text-center input-terima" 
                                               min="0" max="{{ $item->qty_pesan }}" value="0">
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-success btn-lg px-5">Simpan Penerimaan</button>
                    </div>
                @elseif($selectedId)
                    <div class="alert alert-warning">Tidak ada barang dalam PO ini.</div>
                @else
                    <div class="text-center text-muted py-5">
                        <em>Silakan pilih Nomer Order barang terlebih dahulu</em>
                    </div>
                @endif

            </form>
        </div>
    </div>

</body>
</html>