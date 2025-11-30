<?php

namespace App\Http\Controllers\Margin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MarginController extends Controller
{
    public function indexAktif()
    {
        $dataMargin = DB::table('viewtablemargin_aktif')->get();
        
        return view('master-admin.margin', ['margin' => $dataMargin]);
    }
}
