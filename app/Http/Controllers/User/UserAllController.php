<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserAllController extends Controller
{
    public function indexAll()
    {
        $dataUserAll = DB::table('viewtableuser_all')->get();
        
        return view('master-admin.user-all', ['userAll' => $dataUserAll]);
    }
}
