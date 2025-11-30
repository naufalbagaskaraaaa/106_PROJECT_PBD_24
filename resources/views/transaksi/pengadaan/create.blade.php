<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Buat Pengadaan Baru</title>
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

    <div class="card">
        <h2>Form Pengadaan Barang</h2>
        
        @if ($errors->any())
            <div style="background-color: #f8d7da; color: #721c24; padding: 10px; margin-bottom: 20px; 
            border: 1px solid #f5c6cb; border-radius: 4px;">
                <strong>Gagal Menyimpan!</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('error'))
            <div style="background-color: #f8d7da; color: #721c24; padding: 10px; margin-bottom: 20px; 
            border: 1px solid #f5c6cb; border-radius: 4px;">
                {{ session('error') }}
            </div>
        @endif
        <form action="{{ url('/transaksi/pengadaan/store') }}" method="POST" onsubmit="disableSubmit()">
        
        <form action="{{ url('/transaksi/pengadaan/store') }}" method="POST">
            @csrf
            
            <div style="margin-bottom: 20px; border-bottom: 1px solid #eee; padding-bottom: 20px;">
                <label>Pilih Vendor:</label>
                <select name="id_vendor" required>
                    <option value="">-- Pilih Vendor --</option>
                    @foreach($vendors as $v)
                        <option value="{{ $v->idVendor }}">{{ $v->nama_vendor }}</option>
                    @endforeach
                </select>
            </div>

            <label>Daftar Barang yg Dibeli:</label>

            <div id="item-container">
                <div class="row-item">
                    <div class="col-barang">
                        <select name="barang_id[]" required>
                            <option value="">-- Pilih Barang --</option>
                            @foreach($barangs as $b)
                                <option value="{{ $b->idBarang }}">{{ $b->nama }} (Rp{{ $b->harga }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-qty">
                        <input type="number" name="jumlah[]" placeholder="Jumlah" required min="1">
                    </div>
                    <div class="col-aksi">
                        <button type="button" class="btn btn-del" onclick="hapusBaris(this)" style="display: none;">X</button>
                    </div>
                </div>
            </div>

            <button type="button" class="btn btn-add" onclick="tambahBaris()">+ Tambah Item</button>

            <button type="submit" class="btn btn-primary" id="btn-simpan">Simpan Transaksi</button>
            <a href="{{ url('/transaksi/pengadaan') }}" class="btn btn-secondary" id="btn-batal">Batal</a>
        </form>
    </div>

    <script>

        function tambahBaris() {
            var container = document.getElementById('item-container');
    
            var barisBaru = container.children[0].cloneNode(true);
    
            barisBaru.querySelector('select').value = "";
            barisBaru.querySelector('input').value = "";
    
            var btnHapus = barisBaru.querySelector('.btn-del');
            btnHapus.style.display = "inline-block";
            btnHapus.style.cursor = "pointer";
            btnHapus.setAttribute('onclick', 'hapusBaris(this)');

            container.appendChild(barisBaru);
        }

        function hapusBaris(btn) {
            var row = btn.parentNode.parentNode;
            if(document.getElementById('item-container').children.length > 1) {
                row.parentNode.removeChild(row);
            }
        }
    </script>

</body>
</html>