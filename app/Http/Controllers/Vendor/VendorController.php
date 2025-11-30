<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VendorController extends Controller
{
    public function indexAktif()
    {
        $dataVendor = DB::table('viewtablevendor_aktif')->get();
        
        return view('master-admin.vendor', ['vendor' => $dataVendor]);
    }
}
