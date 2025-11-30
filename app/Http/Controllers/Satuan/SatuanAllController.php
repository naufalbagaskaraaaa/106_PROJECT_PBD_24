<?php

namespace App\Http\Controllers\Satuan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SatuanAllController extends Controller
{
    public function indexAll()
    {
        $dataSatuanAll = DB::table('viewtablesatuan_all')->get();
        
        return view('master-admin.satuan-all', ['satuanAll' => $dataSatuanAll]);
    }
}
