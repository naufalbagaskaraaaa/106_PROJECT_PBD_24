<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VendorAllController extends Controller
{
    public function indexAll()
    {
        $dataVendorAll = DB::table('viewtablevendor_all')->get();
        
        return view('master-admin.vendor-all', ['vendorAll' => $dataVendorAll]);
    }
}
