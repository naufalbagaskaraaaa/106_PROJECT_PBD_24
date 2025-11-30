<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenjualanController extends Controller
{
    public function index()
    {
        $data = DB::table('viewtablepenjualan')->orderBy('id nota', 'desc')->get();
        return view('transaksi.penjualan.index', compact('data'));
    }

    public function create()
    {
        $barangs = DB::select("
            SELECT b.idBarang, b.nama, b.harga, 
            (SELECT stock FROM kartu_stok ks WHERE ks.idBarang = b.idBarang ORDER BY idKartu_stok DESC LIMIT 1) as sisa_stok
            FROM barang b
            WHERE b.status = 1
        ");

        return view('transaksi.penjualan.create', compact('barangs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'barang_id' => 'required|array',
            'jumlah' => 'required|array',
            'jumlah.*' => 'required|numeric|min:1',
        ]);

        try {
            $idPenjualan = null;

            DB::transaction(function () use ($request, &$idPenjualan) {
                $idUser = 1;

                DB::statement("CALL sp_create_penjualan(?)", [$idUser]);
                
                $newTrx = DB::table('penjualan')->orderBy('idPenjualan', 'desc')->first();
                $idPenjualan = $newTrx->idPenjualan;

                foreach ($request->barang_id as $index => $idBarang) {
                    $qty = $request->jumlah[$index];
                    
                    DB::statement("CALL sp_insert_detail_penjualan(?, ?, ?)", [
                        $idPenjualan, $idBarang, $qty
                    ]);
                }
            });

            return redirect('/transaksi/penjualan/show/' . $idPenjualan)->with('success', 'Transaksi Berhasil!');

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal: ' . $e->getMessage())->withInput();
        }
    }

    public function show($id)
    {
        $header = DB::table('penjualan')
                    ->join('user', 'penjualan.idUser', '=', 'user.idUser')
                    ->where('penjualan.idPenjualan', $id)
                    ->select('penjualan.*', 'user.username')
                    ->first();

        if (!$header) return redirect('/transaksi/penjualan');

        $details = DB::table('detail_penjualan')
                    ->join('barang', 'detail_penjualan.idBarang', '=', 'barang.idBarang')
                    ->join('satuan', 'barang.idSatuan', '=', 'satuan.idSatuan')
                    ->where('detail_penjualan.idPenjualan', $id)
                    ->select('detail_penjualan.*', 'barang.nama as nama_barang', 'satuan.nama_satuan')
                    ->get();

        return view('transaksi.penjualan.show', compact('header', 'details'));
    }
}