<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KartuStokController extends Controller
{
    public function index()
    {
        $data = DB::table('kartu_stok')
                ->join('barang', 'kartu_stok.idBarang', '=', 'barang.idBarang')
                ->join('satuan', 'barang.idSatuan', '=', 'satuan.idSatuan')
                ->orderBy('idKartu_stok', 'desc')
                ->select('kartu_stok.*', 'barang.nama as nama_barang', 'satuan.nama_satuan')
                ->get();

        return view('transaksi.kartu_stok.index', compact('data'));
    }
}