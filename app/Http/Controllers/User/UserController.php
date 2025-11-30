<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function indexAktif()
    {
        $dataUser = DB::table('viewtableuser_aktif')->get();
        
        return view('master-admin.user', ['user' => $dataUser]);
    }
}
