<?php

namespace App\Http\Controllers\Satuan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SatuanController extends Controller
{
    public function indexAktif()
    {
        $dataSatuan = DB::table('viewtablesatuan_aktif')->get();
        
        return view('master-admin.satuan', ['satuan' => $dataSatuan]);
    }
}
