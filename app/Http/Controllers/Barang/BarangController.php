<?php

namespace App\Http\Controllers\Barang;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

// terimakasih atas ilmunya ibu

class BarangController extends Controller
{
    public function indexAktif()
    {
        $dataBarang = DB::table('viewtablebarang_aktif')->orderBy('nomor barang', 'asc')->get();
    
        return view('master-admin.barang', ['barang' => $dataBarang]);
    }
}
