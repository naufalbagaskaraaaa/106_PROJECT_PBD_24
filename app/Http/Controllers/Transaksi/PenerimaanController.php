<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenerimaanController extends Controller
{
    public function index()
    {
        $data = DB::table('viewtablepenerimaan')->orderBy('id penerimaan', 'asc')->get();
        return view('transaksi.penerimaan.index', compact('data'));
    }

    public function create(Request $request)
    {
        $selectedId = $request->query('id_po');
        $items = [];

        $pos = DB::table('pengadaan')
                ->join('vendor', 'pengadaan.idVendor', '=', 'vendor.idVendor')
                ->whereIn('pengadaan.status', ['P', 'I']) 
                ->orderBy('idPengadaan', 'desc')
                ->select('pengadaan.*', 'vendor.nama_vendor')
                ->get();

        if ($selectedId) {
        $items = DB::table('detail_pengadaan as dp')
                ->join('barang as b', 'dp.idBarang', '=', 'b.idBarang')
                ->join('satuan as s', 'b.idSatuan', '=', 's.idSatuan')
                ->where('dp.idPengadaan', $selectedId)
                ->select([
                    'dp.idBarang',
                    'b.nama as nama_barang',
                    's.nama_satuan',
                    'dp.jumlah as qty_pesan',
                    
                    DB::raw('(
                        SELECT COALESCE(SUM(dpr.jumlah_diterima), 0)
                        FROM detail_penerimaan dpr
                        JOIN penerimaan pr ON dpr.idPenerimaan = pr.idPenerimaan
                        WHERE pr.idPengadaan = dp.idPengadaan 
                        AND dpr.idBarang = dp.idBarang
                    ) as qty_sudah_terima')
                ])->get();
        }

        return view('transaksi.penerimaan.create', compact('pos', 'items', 'selectedId'));
    }

    public function createStep2(Request $request)
    {
        $idPengadaan = $request->id_pengadaan;

        $po = DB::table('pengadaan')
                ->join('vendor', 'pengadaan.idVendor', '=', 'vendor.idVendor')
                ->where('pengadaan.idPengadaan', $idPengadaan)
                ->first();

        $items = DB::table('detail_pengadaan')
                ->join('barang', 'detail_pengadaan.idBarang', '=', 'barang.idBarang')
                ->where('detail_pengadaan.idPengadaan', $idPengadaan)
                ->select('detail_pengadaan.*', 'barang.nama as nama_barang')
                ->get();

        return view('transaksi.penerimaan.create-step2', compact('po', 'items'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_pengadaan' => 'required',
            'barang_id' => 'required|array',
            'jumlah_terima' => 'required|array',
        ]);

        try {
            $idUser = 1; 

            DB::transaction(function () use ($request, $idUser) {
                
                DB::statement("CALL sp_create_penerimaan(?, ?)", [
                    $request->id_pengadaan, 
                    $idUser
                ]);
                
                $newRc = DB::table('penerimaan')->orderBy('idPenerimaan', 'desc')->first();
                if (!$newRc) {
                    throw new \Exception("Gagal membuat header penerimaan.");
                }
                $idPenerimaan = $newRc->idPenerimaan;

                foreach ($request->barang_id as $index => $idBarang) {
                    $qtyTerima = $request->jumlah_terima[$index];

                    if ($qtyTerima > 0) {

                        DB::statement("CALL sp_insert_detail_penerimaan(?, ?, ?, ?)", [
                            $idPenerimaan,  
                            $idBarang,      
                            $qtyTerima,     
                            1               
                        ]);
                    }
                }
            });

            $lastRc = DB::table('penerimaan')->orderBy('idPenerimaan', 'desc')->first();
            return redirect('/transaksi/penerimaan/show/' . $lastRc->idPenerimaan)
                   ->with('Berhasil');

        } catch (\Exception $e) {
            return back()->with('error' . $e->getMessage())
                         ->withInput();
        }
    }

    public function show($id)
    {
        $header = DB::table('penerimaan')
                    ->join('pengadaan', 'penerimaan.idPengadaan', '=', 'pengadaan.idPengadaan')
                    ->join('vendor', 'pengadaan.idVendor', '=', 'vendor.idVendor')
                    ->where('penerimaan.idPenerimaan', $id)
                    ->select(
                        'penerimaan.*', 
                        'vendor.nama_vendor', 
                        'pengadaan.status as status_po',
                        'pengadaan.idPengadaan'
                    )
                    ->first();

        if (!$header) return redirect('/transaksi/penerimaan');

        $targetBarang = DB::table('detail_pengadaan')
                        ->join('barang', 'detail_pengadaan.idBarang', '=', 'barang.idBarang')
                        ->join('satuan', 'barang.idSatuan', '=', 'satuan.idSatuan')
                        ->where('detail_pengadaan.idPengadaan', $header->idPengadaan)
                        ->select('barang.idBarang', 'barang.nama', 'detail_pengadaan.jumlah as jumlah_pesan', 'satuan.nama_satuan')
                        ->get();

        $sudahDiterima = DB::table('detail_penerimaan')
                        ->join('barang', 'detail_penerimaan.idBarang', '=', 'barang.idBarang')
                        ->join('satuan', 'barang.idSatuan', '=', 'satuan.idSatuan')
                        ->where('detail_penerimaan.idPenerimaan', $id)
                        ->select('detail_penerimaan.*', 'barang.nama as nama_barang', 'satuan.nama_satuan')
                        ->get();

        return view('transaksi.penerimaan.show', compact('header', 'targetBarang', 'sudahDiterima'));
    }
}