<?php

namespace App\Http\Controllers\Barang;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

// terimakasih atas ilmunya ibu

class BarangAllController extends Controller
{
    public function indexAll()
    {
        $dataBarangAll = DB::table('viewtablebarang_all')->orderBy('nomor barang', 'asc')->get();

        return view('master-admin.barang-all', ['barangAll' => $dataBarangAll]);
    }
    
}

// ini saya mau bikin login, tapi gajadi