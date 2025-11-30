<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>From Penjualan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: Arial, sans-serif; background-color: #f9f9f9; color: #333; padding: 20px; }
        .card { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); max-width: 800px; margin: 0 auto; }
        h2 { color: #2c5aa0; margin-top: 0; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        select, input { padding: 8px; border: 1px solid #ccc; border-radius: 4px; width: 100%; box-sizing: border-box; }
        .row-item { display: flex; gap: 10px; margin-bottom: 10px; align-items: flex-end; }
        .col-barang { flex: 3; }
        .col-qty { flex: 1; }
        .col-aksi { flex: 0.5; }
        .btn { padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; color: white; font-weight: bold; text-decoration: none; display: inline-block; }
        .btn-primary { background-color: #2c5aa0; width: 100%; margin-top: 20px; }
        .btn-secondary { background-color: #6c757d; margin-top: 10px; text-align: center; width: 100%; box-sizing: border-box; }
        .btn-add { background-color: #28a745; margin-bottom: 15px; }
        .btn-del { background-color: #dc3545; padding: 8px; }
        table { width: 100%; margin-top: 10px; border-collapse: collapse; }
        th { text-align: left; background: #eee; padding: 10px; }
    </style>
</head>
<body>

    <div class="container" style="max-width: 800px;">
        
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="card p-4">
            <h4 class="mb-4 text-primary fw-bold">From Penjualan</h4>

            <form action="{{ url('/transaksi/penjualan/store') }}" method="POST">
                @csrf
                
                <div id="item-container">
                    <div class="row mb-2 align-items-center row-item">
                        <div class="col-7">
                            <label class="fw-bold" style="font-size:0.9em">Pilih Barang</label>
                            <select name="barang_id[]" class="form-select" required>
                                <option value="">-- Pilih Barang --</option>
                                @foreach($barangs as $b)
                                    <option value="{{ $b->idBarang }}" {{ $b->sisa_stok <= 0 ? 'disabled' : '' }}>
                                        {{ $b->nama }} | Rp{{ number_format($b->harga) }} (Stok: {{ $b->sisa_stok ?? 0 }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-3">
                            <label class="fw-bold" style="font-size:0.9em">Jumlah</label>
                            <input type="number" name="jumlah[]" class="form-control" min="1" required>
                        </div>
                        <div class="col-2 pt-4">
                             <button type="button" class="btn btn-danger btn-sm" onclick="hapusBaris(this)" style="display:none;">X</button>
                        </div>
                    </div>
                </div>

                <button type="button" class="btn btn-add" onclick="tambahBaris()">+ Tambah Item</button>

                <hr class="my-4">
                
                <div class="d-grid">
                    <button type="submit" class="btn btn-success btn-lg btn-primary">Bayar Sekarang</button>
                    <a href="{{ url('/') }}" class="btn btn-secondary" id="btn-batal">Batal</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        function tambahBaris() {
            var container = document.getElementById('item-container');
            var row = container.children[0].cloneNode(true);
            
            row.querySelector('select').value = "";
            row.querySelector('input').value = "";
            
            row.querySelector('button').style.display = 'inline-block';

            container.appendChild(row);
        }

        function hapusBaris(btn) {
            btn.closest('.row-item').remove();
        }
    </script>
</body>
</html>