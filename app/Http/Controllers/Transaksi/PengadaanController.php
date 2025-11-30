<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengadaanController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('viewtablepengadaan')->orderBy('id pesanan', 'asc');

        if ($request->has('status') && $request->status != '') {
            $statuses = explode(',', $request->status);
            $statuses = array_map('trim', $statuses);

            $query->whereIn('status_kode', $statuses); 
        }
        
        $data = $query->orderBy('id pesanan', 'desc')->get();

        return view('transaksi.pengadaan.index', compact('data'));
    }

    public function create()
    {
        $vendors = DB::table('vendor')->where('status', '1')->get();
        $barangs = DB::table('barang')->where('status', 1)->get(); 

        return view('transaksi.pengadaan.create', compact('vendors', 'barangs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_vendor' => 'required',
            'barang_id' => 'required|array',
            'barang_id.*' => 'required',
            'jumlah' => 'required|array',
            'jumlah.*' => 'required|numeric|min:1',
        ]);

        try {
            $idPengadaanBaru = null;

            DB::transaction(function () use ($request, &$idPengadaanBaru) {
                $idUser = 1;
                DB::statement("CALL sp_create_pengadaan(?, ?)", [$idUser, $request->id_vendor]);

                $newTrx = DB::table('pengadaan')->orderBy('idPengadaan', 'desc')->first();
                
                if (!$newTrx) {
                    throw new \Exception("Gagal membuat header transaksi.");
                }
                
                $idPengadaanBaru = $newTrx->idPengadaan;

                foreach ($request->barang_id as $index => $idBarang) {
                    $qty = $request->jumlah[$index];

                    DB::statement("CALL sp_insert_detail_pengadaan(?, ?, ?)", [
                        $idPengadaanBaru,
                        $idBarang,
                        $qty
                    ]);
                }
            });

            return redirect('/transaksi/pengadaan/show/' . $idPengadaanBaru)
                   ->with('Pengadaan Berhasil Disimpan');

        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi Kesalahan: ' . $e->getMessage())
                         ->withInput();
        }
    }

    public function show($id)
    {
        $header = DB::table('pengadaan')
                    ->join('vendor', 'pengadaan.idVendor', '=', 'vendor.idVendor')
                    ->where('pengadaan.idPengadaan', $id)
                    ->first();

        if (!$header) {
            return redirect('/transaksi/pengadaan');
        }

        $details = DB::table('detail_pengadaan')
                    ->join('barang', 'detail_pengadaan.idBarang', '=', 'barang.idBarang')
                    ->join('satuan', 'barang.idSatuan', '=', 'satuan.idSatuan')
                    ->where('detail_pengadaan.idPengadaan', $id)
                    ->select(
                        'detail_pengadaan.*', 
                        'barang.nama as nama_barang',
                        'satuan.nama_satuan'
                    )
                    ->get();

        return view('transaksi.pengadaan.show', compact('header', 'details'));
    }

    public function cancel($id)
    {
        $header = DB::table('pengadaan')->where('idPengadaan', $id)->first();

        if (!$header) {
            return back()->with('gadaa datanya');
        }

        if ($header->status != 'P') {
            return back()->with('hanya pengadaan dengan status pending yang bisa di cancel');
        }

        DB::table('pengadaan')
            ->where('idPengadaan', $id)
            ->update(['status' => 'B']);

        return back()->with('success');
    }
}
