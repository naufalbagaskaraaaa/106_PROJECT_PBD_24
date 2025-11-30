<?php

namespace App\Http\Controllers\Margin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MarginAllController extends Controller
{
    public function indexAll()
    {
        $dataMarginAll = DB::table('viewtablemargin_all')->get();
        
        return view('master-admin.margin-all', ['marginAll' => $dataMarginAll]);
    }
}
